<?php

namespace LakM\Commenter;

use Carbon\Carbon;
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
                    return new UserData(
                        name: $guest->name,
                        photo: $guest->ownerPhotoUrl(),
                        profileUrl: $guest->profileUrl(),
                    );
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
                    return new UserData(
                        name: $user->name(),
                        photo: $user->photoUrl(),
                        profileUrl: $user->profileUrl(),
                    );
                }
            );
    }

    public static function usersCount(): int
    {
        return config('commenter.user_model')::query()->count();
    }

    /**
     * @param  Model&CommentableContract  $relatedModel
     * @return \Illuminate\Support\Collection<int, UserData>
     */
    public static function participants(Model $relatedModel): \Illuminate\Support\Collection
    {
        $activities = self::participantActivities($relatedModel);

        if ($activities->isEmpty()) {
            return collect();
        }

        return self::resolveParticipantOwners($activities);
    }

    /**
     * @param  Model&CommentableContract  $relatedModel
     * @return \Illuminate\Support\Collection<int, array{type: string, id: mixed, timestamp: int, message_id: int}>
     */
    private static function participantActivities(Model $relatedModel): \Illuminate\Support\Collection
    {
        $driver = ModelResolver::commentModel()->getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb', 'pgsql', 'sqlite'], true)) {
            return self::participantActivitiesUsingCte($relatedModel);
        }

        return self::participantActivitiesUsingTraversal($relatedModel);
    }

    /**
     * @param  Model&CommentableContract  $relatedModel
     * @return \Illuminate\Support\Collection<int, array{type: string, id: mixed, timestamp: int, message_id: int}>
     */
    private static function participantActivitiesUsingCte(Model $relatedModel): \Illuminate\Support\Collection
    {
        $connection = ModelResolver::commentModel()->getConnection();
        $grammar = $connection->getQueryGrammar();

        $table = $grammar->wrapTable(ModelResolver::commentModel()->getTable());
        $commentMorphClass = ModelResolver::commentModel()->getMorphClass();
        $replyMorphClass = ModelResolver::replyModel()->getMorphClass();

        $commentApprovedClause = $relatedModel->approvalRequired() ? ' AND c.approved' : '';
        $replyApprovedClause = config('commenter.reply.approval_required') ? ' AND r.approved' : '';

        $sql = <<<SQL
                WITH RECURSIVE comment_thread AS (
                    SELECT c.id, c.commenter_type, c.commenter_id, c.created_at
                    FROM {$table} AS c
                    WHERE c.commentable_type = ? AND c.commentable_id = ?{$commentApprovedClause}
                    UNION ALL
                    SELECT r.id, r.commenter_type, r.commenter_id, r.created_at
                    FROM {$table} AS r
                    INNER JOIN comment_thread AS t ON r.reply_id = t.id
                    WHERE r.reply_type IN (?, ?){$replyApprovedClause}
                )
                SELECT commenter_type, commenter_id, created_at, id
                FROM (
                    SELECT commenter_type, commenter_id, created_at, id,
                           ROW_NUMBER() OVER (
                               PARTITION BY commenter_type, commenter_id
                               ORDER BY created_at DESC, id DESC
                           ) AS row_num
                    FROM comment_thread
                    WHERE commenter_type IS NOT NULL AND commenter_type <> ''
                      AND commenter_id IS NOT NULL
                ) AS ranked
                WHERE row_num = 1
                ORDER BY created_at DESC, id DESC
                SQL;

        $rows = $connection->select($sql, [
            $relatedModel->getMorphClass(),
            $relatedModel->getKey(),
            $commentMorphClass,
            $replyMorphClass,
        ]);

        return collect($rows)
            ->map(function ($row): array {
                $row = (array) $row;

                return [
                    'type' => (string) $row['commenter_type'],
                    'id' => $row['commenter_id'],
                    'timestamp' => $row['created_at'] !== null
                        ? Carbon::parse($row['created_at'])->getTimestamp()
                        : 0,
                    'message_id' => (int) $row['id'],
                ];
            })
            ->values();
    }

    /**
     * @param  Model&CommentableContract  $relatedModel
     * @return \Illuminate\Support\Collection<int, array{type: string, id: mixed, timestamp: int, message_id: int}>
     */
    private static function participantActivitiesUsingTraversal(Model $relatedModel): \Illuminate\Support\Collection
    {
        $commentModel = ModelResolver::commentModel();
        $connection = $commentModel->getConnection();
        $commentMorphClass = $commentModel->getMorphClass();
        $replyMorphClass = ModelResolver::replyModel()->getMorphClass();
        $table = $commentModel->getTable();
        $columns = ['id', 'commenter_type', 'commenter_id', 'created_at'];

        $latestByOwner = [];
        $visited = [];

        $commentQuery = $connection->table($table)
            ->where('commentable_type', $relatedModel->getMorphClass())
            ->where('commentable_id', $relatedModel->getKey());

        if ($relatedModel->approvalRequired()) {
            $commentQuery->where('approved', true);
        }

        $comments = $commentQuery->get($columns);

        foreach ($comments as $comment) {
            $comment = (array) $comment;
            $visited[$comment['id']] = true;
            self::recordParticipantActivity($latestByOwner, $comment);
        }

        $replyApprovalRequired = (bool) config('commenter.reply.approval_required');
        $parentIds = $comments->pluck('id')->all();
        $parentType = $commentMorphClass;

        while ($parentIds !== []) {
            $replyQuery = $connection->table($table)
                ->where('reply_type', $parentType)
                ->whereIn('reply_id', $parentIds);

            if ($replyApprovalRequired) {
                $replyQuery->where('approved', true);
            }

            $replies = $replyQuery->get($columns);

            if ($replies->isEmpty()) {
                break;
            }

            $nextParentIds = [];

            foreach ($replies as $reply) {
                $reply = (array) $reply;

                if (isset($visited[$reply['id']])) {
                    continue;
                }

                $visited[$reply['id']] = true;
                $nextParentIds[] = $reply['id'];
                self::recordParticipantActivity($latestByOwner, $reply);
            }

            $parentIds = $nextParentIds;
            $parentType = $replyMorphClass;
        }

        return collect($latestByOwner)
            ->map(fn (array $meta): array => [
                'type' => $meta['type'],
                'id' => $meta['id'],
                'timestamp' => $meta['timestamp'],
                'message_id' => $meta['message_id'],
            ])
            ->sort(fn (array $a, array $b): int => [$b['timestamp'], $b['message_id']] <=> [$a['timestamp'], $a['message_id']])
            ->values();
    }

    /**
     * @param  array<string, array{type: string, id: mixed, timestamp: int, message_id: int}>  $latestByOwner
     * @param  array<string, mixed>  $message
     */
    private static function recordParticipantActivity(array &$latestByOwner, array $message): void
    {
        if (empty($message['commenter_type']) || empty($message['commenter_id'])) {
            return;
        }

        $type = (string) $message['commenter_type'];
        $id = $message['commenter_id'];
        $key = $type . ':' . $id;
        $timestamp = $message['created_at'] !== null
            ? Carbon::parse($message['created_at'])->getTimestamp()
            : 0;
        $messageId = (int) $message['id'];

        $existing = $latestByOwner[$key] ?? null;

        if (
            $existing === null
            || $timestamp > $existing['timestamp']
            || ($timestamp === $existing['timestamp'] && $messageId > $existing['message_id'])
        ) {
            $latestByOwner[$key] = [
                'type' => $type,
                'id' => $id,
                'timestamp' => $timestamp,
                'message_id' => $messageId,
            ];
        }
    }

    /**
     * @param  \Illuminate\Support\Collection<int, array{type: string, id: mixed, timestamp: int, message_id: int}>  $activities
     * @return \Illuminate\Support\Collection<int, UserData>
     */
    private static function resolveParticipantOwners(\Illuminate\Support\Collection $activities): \Illuminate\Support\Collection
    {
        $activitiesByType = [];

        foreach ($activities as $activity) {
            $activitiesByType[$activity['type']][(string) $activity['id']] = $activity;
        }

        $guestClass = ModelResolver::guestClass();
        $participants = [];

        foreach ($activitiesByType as $type => $entries) {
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

            foreach ($entries as $id => $activity) {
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
                    'timestamp' => $activity['timestamp'],
                    'message_id' => $activity['message_id'],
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
