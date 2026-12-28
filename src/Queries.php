<?php

namespace LakM\Commenter;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Auth\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use LakM\Commenter\Abstracts\AbstractQueries;
use LakM\Commenter\Builders\MessageBuilder;
use LakM\Commenter\Builders\ReactionBuilder;
use LakM\Commenter\Contracts\CommentableContract;
use LakM\Commenter\Contracts\CommenterContract;
use LakM\Commenter\Data\UserData;
use LakM\Commenter\Enums\Sort;
use LakM\Commenter\ModelResolver as M;
use LakM\Commenter\Models\Comment;
use LakM\Commenter\Models\Guest;
use LakM\Commenter\Models\Message;
use LakM\Commenter\Models\Reaction;
use LakM\Commenter\Models\Reply;

class Queries extends AbstractQueries
{
    public static function guestCommentCount(Model $relatedModel): int
    {
        return M::commentQuery()
            ->currentGuest()
            ->count();
    }

    /**
     * @param Authenticatable&CommenterContract $user
     * @param Model&CommentableContract $relatedModel
     * @return int
     */
    public static function userCommentCount(Authenticatable $user, Model $relatedModel): int
    {
        $alias = $relatedModel->getMorphClass();

        /** @var MessageBuilder<Comment> $commentQuery */
        $commentQuery = $user
            ->comments()
            ->getQuery();

        return $commentQuery->currentUser($user)
         ->count();
    }

    /**
     * @param MessageBuilder $query
     * @param Model&CommentableContract $relatedModel
     * @param Sort $sortBy
     * @param string $filter
     * @return MessageBuilder<Comment>
     */
    public static function applyFilters(
        MessageBuilder $query,
        Model $relatedModel,
        Sort $sortBy,
        string $filter
    ): MessageBuilder {
        $commentClass = ModelResolver::commentClass();

        return $query->currentUserFilter($relatedModel, $filter)
            ->withOwnerReactions($relatedModel)
            ->with('commenter')
            ->withCount(self::addCount())
            ->repliesCount()
            ->checkApproval($relatedModel)
            ->when(
                Helpers::isModernTheme() && $query->getModel() instanceof $commentClass,
                // @phpstan-ignore-next-line
                fn (Builder $query) => $query->addScore()
            )
            ->when(
                $sortBy === Sort::LATEST,
                fn (Builder $query) => $query->latest()
            )
            ->when($sortBy === Sort::OLDEST, function (Builder $query) {
                return $query->oldest();
            })
            ->when($sortBy === Sort::REPLIES, function (Builder $query) {
                return $query->orderByDesc('replies_count');
            })
            ->when($sortBy === Sort::TOP, function (Builder $query) {
                return $query
                    // @phpstan-ignore-next-line
                    ->addScore()
                    ->orderByDesc("score");
            });
    }

    /**
     * @param Model&CommentableContract $relatedModel
     * @param int|null $limit
     * @param Sort $sortBy
     * @param string $filter
     * @return LengthAwarePaginator|Collection
     */
    public static function allRelatedComments(
        Model $relatedModel,
        ?int $limit,
        Sort $sortBy,
        string $filter = ''
    ): LengthAwarePaginator|Collection {
        /** @var MessageBuilder<Comment> $commentQuery */
        $commentQuery = $relatedModel->comments()->getQuery();

        return static::applyFilters($commentQuery, $relatedModel, $sortBy, $filter)
            ->when(
                $relatedModel->paginationEnabled(),
                fn (Builder $query) => $query->paginate($limit),
                fn (Builder $query) => $query->get()
            );
    }

    /**
     * @param Model&CommentableContract $relatedModel
     * @param mixed $commentId
     * @param int|null $limit
     * @param Sort $sortBy
     * @param string $filter
     * @return Collection
     */
    public static function relatedComment(
        Model $relatedModel,
        mixed $commentId,
        ?int $limit,
        Sort $sortBy,
        string $filter = ''
    ): Collection {
        /** @var MessageBuilder<Comment> $commentQuery */
        $commentQuery = ModelResolver::commentQuery()->where('id', $commentId);

        return self::applyFilters($commentQuery, $relatedModel, $sortBy, $filter)
            ->get();
    }

    /**
     * @param Model&CommentableContract $relatedModel
     * @return Message|null
     */
    public static function pinnedMsg(
        Model $relatedModel,
    ): ?Message {
        /** @var MessageBuilder<Comment> $commentQuery */
        $commentQuery = $relatedModel->comments()->getQuery();
        $commentQuery = $commentQuery->isPinned();

        $pinnedComment = self::applyFilters($commentQuery, $relatedModel, Sort::TOP, '')
            ->first();

        if ($pinnedComment) {
            return $pinnedComment;
        }

        /** @var MessageBuilder<Comment> $commentQuery */
        $pinnedComment = $relatedModel->comments()->with('replies', function ($query) {
            $query->where('is_pinned', true);
        })->first();

        if ($pinnedComment) {
            $reply = $pinnedComment['replies']->first();

            if ($reply) {
                $replyQuery = ModelResolver::replyQuery()->where('id', $reply->getKey())->with('comment');

                return self::applyFilters($replyQuery, $relatedModel, Sort::LATEST, '')
                    ->first();
            }
        }

        return null;
    }

    public static function addCount(): array
    {
        $count = [];

        foreach (array_keys(config('commenter.reactions')) as $reaction) {
            $name = Str::plural($reaction);
            $key = "reactions as {$name}_count";
            $count[$key] = function (Builder $query) use ($reaction) {
                return $query->whereType($reaction);
            };
        }
        return $count;
    }

    /**
     * @param Message $message
     * @param string $reactionType
     * @param int $limit
     * @param bool $authMode
     * @return \Illuminate\Support\Collection<int, UserData>
     */
    public static function reactedUsers(
        Message $message,
        string $reactionType,
        int $limit,
        bool $authMode
    ): \Illuminate\Support\Collection {
        /** @var ReactionBuilder<Reaction> $reactionQuery */
        $reactionQuery = $message->reactions()->getQuery();

        $reactions = $reactionQuery
            ->whereType($reactionType)
            ->with('owner')
            ->limit($limit)
            ->get();

        return $reactions->map(function (Reaction $reaction) use ($authMode) {
            return new UserData(name: $reaction->ownerName($authMode), photo: $reaction->ownerPhotoUrl());
        });
    }

    public static function lastReactedUser(Message $message, string $reactionType, bool $authMode): ?UserData
    {
        /** @var ReactionBuilder<Reaction> $reactionQuery */
        $reactionQuery = $message->reactions()->getQuery();

        $reaction = $reactionQuery
            ->whereType($reactionType)
            ->with('owner')
            ->latest()
            ->first();

        if ($reaction) {
            return new UserData(name: $reaction->ownerName($authMode), photo: $reaction->ownerPhotoUrl());
        }

        return $reaction;
    }

    public static function userReplyCountForMessage(Message $message, bool $guestMode, ?Authenticatable $user): int
    {
        /** @var MessageBuilder<Reply> $replyQuery */
        $replyQuery = $message->replies()->getQuery();

        return $replyQuery
            ->when(
                !$guestMode,
                function (MessageBuilder $query) use ($user) {
                    $query->currentUser($user);
                },
                function (MessageBuilder $query) {
                    $query->currentGuest();
                }
            )
            ->count();
    }

    /**
     * @param Message $message
     * @param Model&CommentableContract $relatedModel
     * @param bool $approvalRequired
     * @param int|null $limit
     * @param Sort $sortBy
     * @param string $filter
     * @return LengthAwarePaginator|Collection
     */
    public static function commentReplies(
        Message $message,
        Model $relatedModel,
        bool $approvalRequired,
        ?int $limit,
        Sort $sortBy,
        string $filter = ''
    ): LengthAwarePaginator|Collection {
        /** @var MessageBuilder<Reply> $replyQuery */
        $replyQuery = $message->replies()->getQuery();

        return $replyQuery
            ->currentUserFilter($relatedModel, $filter)
            ->with('commenter')
            ->withOwnerReactions($relatedModel)
            ->when(!$relatedModel->guestModeEnabled(), fn (MessageBuilder $query) => $query->with('commenter'))
            ->when($approvalRequired, fn (MessageBuilder $query) => $query->approved())
            ->when($sortBy === Sort::LATEST, function (Builder $query) {
                return $query->latest();
            })
            ->when($sortBy === Sort::OLDEST, function (Builder $query) {
                return $query->oldest();
            })
            ->withCount(self::addCount())
            ->repliesCount()
            ->latest()
            ->when(
                config('commenter.reply.pagination.enabled'),
                fn (Builder $query) => $query->paginate($limit),
                fn (Builder $query) => $query->get()
            );
    }

    public static function usersStartWithName(string $name, bool $guestMode, int $limit): \Illuminate\Support\Collection
    {
        if ($guestMode) {
            return M::guestQuery()
                ->where('name', 'like', "{$name}%")
                ->limit($limit)
                ->get()
                // @phpstan-ignore-next-line
                ->transform(function (Guest $guest) {
                    return new UserData(name: $guest->name, photo: $guest->ownerPhotoUrl());
                });
        }

        return M::userQuery()
            ->where('name', 'like', "{$name}%")
            ->limit($limit)
            ->get()
            ->transform(
                /**
                 * @param User&CommenterContract $user
                 * @return UserData
                 * @phpstan-ignore-next-line
                 */
                function (User $user) {
                    // @phpstan-ignore-next-line
                    return new UserData(name: $user->name(), photo: $user->photoUrl());
                }
            );
    }

    public static function usersCount(): int
    {
        return config('commenter.user_model')::query()->count();
    }

    public static function participants(Model $relatedModel): \Illuminate\Support\Collection
    {
        $commentMorphClass = ModelResolver::commentModel()->getMorphClass();
        $replyMorphClass = ModelResolver::replyModel()->getMorphClass();

        $columns = ['id', 'commenter_type', 'commenter_id', 'created_at'];

        /** @var MessageBuilder<Comment> $commentQuery */
        $commentQuery = $relatedModel
            ->comments()
            ->getQuery();

        $comments = $commentQuery
            ->when($relatedModel->approvalRequired(), fn (MessageBuilder $query) => $query->approved())
            ->get($columns);

        $messages = $comments->all();
        $visited = $comments->pluck('id')->mapWithKeys(fn ($id) => [$id => true])->all();
        $parentIds = $comments->pluck('id')->all();

        $replyApprovalRequired = (bool) config('commenter.reply.approval_required');
        $parentType = $commentMorphClass;

        while ($parentIds !== []) {
            $replies = ModelResolver::replyQuery()
                ->where('reply_type', $parentType)
                ->whereIn('reply_id', $parentIds)
                ->when($replyApprovalRequired, fn (Builder $query) => $query->approved())
                ->get($columns)
                ->reject(fn ($reply) => isset($visited[$reply->id]))
                ->values();

            if ($replies->isEmpty()) {
                break;
            }

            foreach ($replies as $reply) {
                $visited[$reply->id] = true;
                $messages[] = $reply;
            }

            $parentIds = $replies->pluck('id')->all();
            $parentType = $replyMorphClass;
        }

        $latestByOwner = [];

        foreach ($messages as $message) {
            if (empty($message->commenter_type) || empty($message->commenter_id)) {
                continue;
            }

            $key = $message->commenter_type . ':' . $message->commenter_id;
            $timestamp = $message->created_at->getTimestamp();
            $messageId = (int) $message->getKey();

            $existing = $latestByOwner[$key] ?? null;

            if (
                $existing === null
                || $timestamp > $existing['timestamp']
                || ($timestamp === $existing['timestamp'] && $messageId > $existing['message_id'])
            ) {
                $latestByOwner[$key] = [
                    'type' => $message->commenter_type,
                    'id' => $message->commenter_id,
                    'timestamp' => $timestamp,
                    'message_id' => $messageId,
                ];
            }
        }

        $ownersByType = [];
        foreach ($latestByOwner as $meta) {
            $ownersByType[$meta['type']][$meta['id']] = $meta;
        }

        $guestClass = ModelResolver::guestClass();
        $participants = [];

        foreach ($ownersByType as $type => $entries) {
            $class = Relation::getMorphedModel($type) ?? $type;

            if (!class_exists($class)) {
                continue;
            }

            $instance = new $class();
            $keyName = $instance->getKeyName();

            $owners = $class::query()
                ->whereIn($keyName, array_keys($entries))
                ->get()
                ->keyBy(fn ($owner) => (string) $owner->getKey());

            foreach ($entries as $id => $meta) {
                $owner = $owners->get((string) $id);

                if (!$owner) {
                    continue;
                }

                $nameColumn = is_a($owner, $guestClass) ? 'name' : config('commenter.user_name_column');
                $name = $owner->getAttribute($nameColumn);

                if (empty($name)) {
                    $name = config('commenter.replace_null_name', '?');
                }

                $photo = method_exists($owner, 'photoUrl') ? $owner->photoUrl() : null;
                $profileUrl = method_exists($owner, 'profileUrl') ? $owner->profileUrl() : null;

                $participants[] = [
                    'timestamp' => $meta['timestamp'],
                    'message_id' => $meta['message_id'],
                    'data' => new UserData(name: $name, photo: $photo, profileUrl: $profileUrl),
                ];
            }
        }

        return collect($participants)
            ->sort(fn (array $a, array $b) => [$b['timestamp'], $b['message_id']] <=> [$a['timestamp'], $a['message_id']])
            ->map(fn (array $participant) => $participant['data'])
            ->values();
    }

    public static function guest(): UserData
    {
        if (!is_null(self::$guest)) {
            return self::$guest;
        }

        $guest = M::guestQuery()
            ->whereNotNull('name')
            ->where('ip_address', request()->ip())
            ->first();

        return self::$guest = new UserData(name: $guest->name ?? '', email: $guest->email ?? '');
    }
}
