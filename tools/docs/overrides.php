<?php

/**
 * Supplementary descriptions used by the backend docs generator.
 *
 * Keys may be:
 * - "Fully\Qualified\ClassName" for class summaries
 * - "Fully\Qualified\ClassName::method" for method summaries
 * - "Fully\Qualified\ClassName::$property" for property descriptions
 * - "Fully\Qualified\Enum::CASE" for enum case descriptions
 */
$overrides = [];

// Actions

$overrides['LakM\Commenter\Actions\Comment\CreateAction'] = 'Creates a comment for a commentable model in auth or guest mode.';
$overrides['LakM\Commenter\Actions\Comment\CreateAction::execute'] = 'Create a comment using auth mode, guest mode, or the custom `$using` callback.';
$overrides['LakM\Commenter\Actions\Comment\UpdateAction'] = 'Updates an existing comment and dispatches the update event.';
$overrides['LakM\Commenter\Actions\Comment\UpdateAction::execute'] = 'Update a comment\'s text, reset approval, and dispatch `CommentUpdated` when the text changed.';
$overrides['LakM\Commenter\Actions\Comment\DeleteAction'] = 'Deletes an existing comment and dispatches the delete event.';
$overrides['LakM\Commenter\Actions\Comment\DeleteAction::execute'] = 'Delete a comment and dispatch `CommentDeleted` when deletion succeeds.';
$overrides['LakM\Commenter\Actions\Reply\CreateAction'] = 'Creates a reply for a comment in auth or guest mode.';
$overrides['LakM\Commenter\Actions\Reply\CreateAction::execute'] = 'Create a reply using auth mode, guest mode, or the custom `$using` callback.';
$overrides['LakM\Commenter\Actions\Reply\UpdateAction'] = 'Updates an existing reply and dispatches the update event.';
$overrides['LakM\Commenter\Actions\Reply\UpdateAction::execute'] = 'Update a reply\'s text, reset approval, and dispatch `ReplyUpdated` when the text changed.';
$overrides['LakM\Commenter\Actions\Reply\DeleteAction'] = 'Deletes an existing reply and dispatches the delete event.';
$overrides['LakM\Commenter\Actions\Reply\DeleteAction::execute'] = 'Delete a reply and dispatch `ReplyDeleted` when deletion succeeds.';
$overrides['LakM\Commenter\Actions\PinMessageAction'] = 'Pins or unpins a message, keeping only one pinned message per commentable model.';
$overrides['LakM\Commenter\Actions\PinMessageAction::execute'] = 'Toggle the pin state of a comment or reply while unpinning any previously pinned messages.';
$overrides['LakM\Commenter\Actions\VerifyGuestAction'] = 'Verifies a passwordless guest email link and authenticates the guest session.';
$overrides['LakM\Commenter\Actions\VerifyGuestAction::execute'] = 'Validate the guest verification link from the request and log the guest into the guest guard.';

foreach ([
    'LakM\Commenter\Actions\Comment\CreateAction',
    'LakM\Commenter\Actions\Comment\UpdateAction',
    'LakM\Commenter\Actions\Comment\DeleteAction',
    'LakM\Commenter\Actions\Reply\CreateAction',
    'LakM\Commenter\Actions\Reply\UpdateAction',
    'LakM\Commenter\Actions\Reply\DeleteAction',
] as $actionClass) {
    $overrides[$actionClass . '::$using'] = 'Optional custom callback invoked instead of the default action logic.';
}

// Queries

$queriesDescriptions = [
    'guestCommentCount' => 'Count comments created by the current guest for a commentable model.',
    'userCommentCount' => 'Count comments created by the given user for a commentable model.',
    'applyFilters' => 'Apply ownership filters, reactions, counts, approval checks, scoring, sorting, and search to a message query.',
    'allRelatedComments' => 'Fetch comments for a commentable model with filtering, sorting, and optional pagination.',
    'relatedComment' => 'Fetch a specific comment for a commentable model with filters applied.',
    'pinnedMsg' => 'Get the currently pinned comment or reply for a commentable model, if one exists.',
    'addCount' => 'Build reaction count aggregate columns for each configured reaction type.',
    'reactedUsers' => 'Get the users who reacted to a message with a specific reaction type.',
    'lastReactedUser' => 'Get the most recent user who reacted to a message with a specific reaction type.',
    'userReplyCountForMessage' => 'Count replies created by the current user or guest for a message.',
    'commentReplies' => 'Fetch replies for a comment with filtering, sorting, reaction counts, and optional pagination.',
    'usersStartWithName' => 'Find users (and guests, in guest mode) whose name starts with the given prefix.',
    'usersCount' => 'Count configured commenter user models, including guests in guest mode.',
    'guest' => 'Resolve the current guest\'s name and email from cached guest data, the secure guest session, or the request IP.',
];

foreach (['LakM\Commenter\Queries', 'LakM\Commenter\Abstracts\AbstractQueries'] as $queriesClass) {
    foreach ($queriesDescriptions as $method => $description) {
        $overrides[$queriesClass . '::' . $method] = $description;
    }
}

$overrides['LakM\Commenter\Queries'] = 'Default query service backed by the configured Eloquent models.';
$overrides['LakM\Commenter\Abstracts\AbstractQueries'] = 'Base query service contract bound to `Queries` in the container. Bind your own implementation to customize query behavior.';
$overrides['LakM\Commenter\Abstracts\AbstractQueries::$guest'] = 'Cached guest data resolved for the current request.';

// Traits / concerns

$commentableDescriptions = [
    'comments' => 'Get all comments attached to this model.',
    'authCheck' => 'Check whether the configured auth guard has an authenticated user.',
    'getAuthGuard' => 'Get the auth guard used for commenter authentication.',
    'canCreateComment' => 'Determine if a comment can be created for this model, enforcing limits and permissions.',
    'guestModeEnabled' => 'Determine if guest mode is enabled for this model through its property or config.',
    'limitExceeded' => 'Check whether the comment limit has been reached for the given user or guest.',
    'paginationEnabled' => 'Check whether comment pagination is enabled.',
    'checkLimitForGuest' => 'Check whether the guest comment count has reached the given limit.',
    'checkLimitForAuthUser' => 'Check whether the user\'s comment count has reached the given limit.',
    'getCommentLimit' => 'Get the comment limit for this model from the model property or config.',
    'approvalRequired' => 'Check whether comments require approval for this model.',
    'getAuthUser' => 'Resolve and validate the currently authenticated commenter for this model.',
    'getCommentsSortOrder' => 'Get the default comment sort order, honoring the model property and config.',
    'getRepliesSortOrder' => 'Get the default reply sort order, honoring the model property and config.',
    'canEditComment' => 'Determine if the given comment can be edited from this model.',
    'canDeleteComment' => 'Determine if the given comment can be deleted from this model.',
];

foreach (['LakM\Commenter\Concerns\Commentable', 'LakM\Commenter\Contracts\CommentableContract'] as $class) {
    foreach ($commentableDescriptions as $method => $description) {
        $overrides[$class . '::' . $method] = $description;
    }
}

$overrides['LakM\Commenter\Concerns\Commentable'] = 'Trait for commentable Eloquent models. Adds the comments relationship and authorization/limit helpers.';
$overrides['LakM\Commenter\Contracts\CommentableContract'] = 'Contract implemented by models that can have comments.';

$commenterDescriptions = [
    'comments' => 'Get all comments written by this model.',
    'profileUrl' => 'Get the profile URL from the column configured by `profile_url_column`.',
    'photoUrl' => 'Get the profile photo URL for this model.',
    'name' => 'Get the display name from the configured user name column.',
    'email' => 'Get the email address from the configured user email column.',
];

foreach (['LakM\Commenter\Concerns\Commenter', 'LakM\Commenter\Contracts\CommenterContract'] as $class) {
    foreach ($commenterDescriptions as $method => $description) {
        $overrides[$class . '::' . $method] = $description;
    }
}

$overrides['LakM\Commenter\Concerns\Commenter'] = 'Trait for commenter models such as `User`. Connects models to comments, reactions, and profile attributes.';
$overrides['LakM\Commenter\Contracts\CommenterContract'] = 'Contract implemented by models that can author comments.';

$overrides['LakM\Commenter\Models\Concerns\HasOwner'] = 'Resolves the display name of a message or reaction owner.';
$overrides['LakM\Commenter\Models\Concerns\HasOwner::ownerName'] = 'Get the owner name, falling back to the configured replacement value.';
$overrides['LakM\Commenter\Models\Concerns\HasProfilePhoto'] = 'Resolves owner profile photo URLs, falling back to Gravatar.';
$overrides['LakM\Commenter\Models\Concerns\HasProfilePhoto::ownerPhotoUrl'] = 'Resolve the owner\'s profile photo URL from config, the owner model, or Gravatar.';
$overrides['LakM\Commenter\Models\Concerns\HasReactions'] = 'Adds a polymorphic reactions relationship to a model.';
$overrides['LakM\Commenter\Models\Concerns\HasReactions::reactions'] = 'Get all reactions owned by this model.';

// Models

$modelMessageProperties = [
    'text' => 'The message body.',
    'guest_name' => 'Legacy guest display name column (use the `commenter` relation instead).',
    'guest_email' => 'Legacy guest email column (use the `commenter` relation instead).',
    'ip_address' => 'Legacy guest IP address column.',
    'approved' => 'Whether the message is approved for display.',
    'is_pinned' => 'Whether the message is pinned.',
    'created_at' => 'Creation timestamp.',
    'updated_at' => 'Last update timestamp.',
    'commenter' => 'The user or guest who authored the message.',
    'commenter_type' => 'Morph class of the message owner.',
    'commenter_id' => 'Primary key of the message owner.',
    'reply_ip' => 'Legacy reply IP address column.',
];

foreach ([
    'LakM\Commenter\Models\Message',
    'LakM\Commenter\Models\Comment',
    'LakM\Commenter\Models\Reply',
] as $messageClass) {
    foreach ($modelMessageProperties as $property => $description) {
        $overrides[$messageClass . '::$' . $property] = $description;
    }
}

$overrides['LakM\Commenter\Models\Message'] = 'Base model for comments and replies. Provides shared relationships, casts, and query scopes.';
$overrides['LakM\Commenter\Models\Message::getTable'] = 'Get the table name from the configured comment model.';
$overrides['LakM\Commenter\Models\Message::newEloquentBuilder'] = 'Return the custom `MessageBuilder` for message queries.';
$overrides['LakM\Commenter\Models\Message::scopeRepliesCount'] = 'Add a `replies_count` subquery column to the query.';
$overrides['LakM\Commenter\Models\Message::isEdited'] = 'Determine if the message has been modified since it was created.';
$overrides['LakM\Commenter\Models\Message::commenter'] = 'Get the user or guest who authored the message.';
$overrides['LakM\Commenter\Models\Message::replies'] = 'Get the replies attached to the message.';
$overrides['LakM\Commenter\Models\Message::reactions'] = 'Get all reactions for the message.';
$overrides['LakM\Commenter\Models\Message::ownerReactions'] = 'Get the current viewer\'s reactions for the message.';

$overrides['LakM\Commenter\Models\Comment'] = 'Comment model stored in the configured comments table alongside replies.';
$overrides['LakM\Commenter\Models\Comment::commentable'] = 'Get the model this comment belongs to.';
$overrides['LakM\Commenter\Models\Comment::replyReactions'] = 'Get reactions left on replies belonging to this comment.';
$overrides['LakM\Commenter\Models\Comment::scopeAddScore'] = 'Add a computed `score` column based on reactions and replies.';

$overrides['LakM\Commenter\Models\Reply'] = 'Reply model stored in the configured comments table with a parent comment relationship.';
$overrides['LakM\Commenter\Models\Reply::comment'] = 'Get the parent comment for this reply.';
$overrides['LakM\Commenter\Models\Reply::commentable'] = 'Get the model this reply belongs to through the reply morph.';

$overrides['LakM\Commenter\Models\Reaction'] = 'Reaction model storing a user\'s or guest\'s reaction to a comment.';
$overrides['LakM\Commenter\Models\Reaction::newEloquentBuilder'] = 'Return the custom `ReactionBuilder` for reaction queries.';
$overrides['LakM\Commenter\Models\Reaction::user'] = 'Get the configured user model relation for the reaction.';
$overrides['LakM\Commenter\Models\Reaction::owner'] = 'Get the commenter (user or guest) who owns the reaction.';

$overrides['LakM\Commenter\Models\Guest'] = 'Guest commenter model used when guest mode is enabled.';
$overrides['LakM\Commenter\Models\Guest::$name'] = 'Guest display name.';
$overrides['LakM\Commenter\Models\Guest::$email'] = 'Guest email address.';
$overrides['LakM\Commenter\Models\Guest::$ip_address'] = 'Guest IP address used to resolve plain guest mode sessions.';
$overrides['LakM\Commenter\Models\Guest::scopeCreateOrUpdate'] = 'Create or update the guest for the current request IP, or return the secure guest session user.';

// Builders

$overrides['LakM\Commenter\Builders\MessageBuilder'] = 'Eloquent query builder for messages with owner, reaction, approval, and pinning helpers.';
$overrides['LakM\Commenter\Builders\MessageBuilder::approved'] = 'Limit the query to approved messages.';
$overrides['LakM\Commenter\Builders\MessageBuilder::checkApproval'] = 'Apply approval filtering when the related model requires it.';
$overrides['LakM\Commenter\Builders\MessageBuilder::withOwnerReactions'] = 'Eager-load reactions owned by the current viewer.';
$overrides['LakM\Commenter\Builders\MessageBuilder::currentUserFilter'] = 'Filter messages by the current user or guest when the `own` filter is active.';
$overrides['LakM\Commenter\Builders\MessageBuilder::guest'] = 'Limit the query to messages authored by guests.';
$overrides['LakM\Commenter\Builders\MessageBuilder::currentGuest'] = 'Limit the query to messages authored by the current guest.';
$overrides['LakM\Commenter\Builders\MessageBuilder::currentUser'] = 'Limit the query to messages authored by the given user.';
$overrides['LakM\Commenter\Builders\MessageBuilder::isPinned'] = 'Limit the query to pinned messages.';

$overrides['LakM\Commenter\Builders\ReactionBuilder'] = 'Eloquent query builder for reactions with auth/guest and reaction type helpers.';
$overrides['LakM\Commenter\Builders\ReactionBuilder::checkMode'] = 'Filter reactions by auth or guest mode.';
$overrides['LakM\Commenter\Builders\ReactionBuilder::guestMode'] = 'Limit the query to reactions owned by the current guest.';
$overrides['LakM\Commenter\Builders\ReactionBuilder::authMode'] = 'Limit the query to reactions owned by the authenticated user.';

// Events

$overrides['LakM\Commenter\Events\Comment\CommentCreated'] = 'Dispatched after a comment is created.';
$overrides['LakM\Commenter\Events\Comment\CommentUpdated'] = 'Dispatched after a comment is updated.';
$overrides['LakM\Commenter\Events\Comment\CommentDeleted'] = 'Dispatched after a comment is deleted.';
$overrides['LakM\Commenter\Events\Reply\ReplyCreated'] = 'Dispatched after a reply is created.';
$overrides['LakM\Commenter\Events\Reply\ReplyUpdated'] = 'Dispatched after a reply is updated.';
$overrides['LakM\Commenter\Events\Reply\ReplyDeleted'] = 'Dispatched after a reply is deleted.';

$overrides['LakM\Commenter\Events\Comment\CommentCreated::$model'] = 'The comment that was created.';
$overrides['LakM\Commenter\Events\Comment\CommentUpdated::$model'] = 'The comment that was updated.';
$overrides['LakM\Commenter\Events\Comment\CommentDeleted::$model'] = 'The comment that was deleted.';
$overrides['LakM\Commenter\Events\Reply\ReplyCreated::$message'] = 'The comment the reply belongs to.';
$overrides['LakM\Commenter\Events\Reply\ReplyCreated::$reply'] = 'The reply that was created.';
$overrides['LakM\Commenter\Events\Reply\ReplyUpdated::$model'] = 'The reply that was updated.';
$overrides['LakM\Commenter\Events\Reply\ReplyDeleted::$model'] = 'The reply that was deleted.';

// Data & enums

$overrides['LakM\Commenter\Data\MessageData'] = 'Data transfer object containing message text and optional commenter identity fields.';
$overrides['LakM\Commenter\Data\MessageData::$text'] = 'The message body.';
$overrides['LakM\Commenter\Data\MessageData::$name'] = 'Optional guest display name.';
$overrides['LakM\Commenter\Data\MessageData::$email'] = 'Optional guest email address.';
$overrides['LakM\Commenter\Data\MessageData::$ip_address'] = 'Guest IP address; defaults to the current request IP.';
$overrides['LakM\Commenter\Data\MessageData::fromArray'] = 'Create message data from an array of fields.';
$overrides['LakM\Commenter\Data\MessageData::toArray'] = 'Convert the message data to an array.';
$overrides['LakM\Commenter\Data\MessageData::toLivewire'] = 'Serialize the message data for Livewire.';
$overrides['LakM\Commenter\Data\MessageData::fromLivewire'] = 'Restore message data from Livewire state.';

$overrides['LakM\Commenter\Data\GuestData'] = 'Data transfer object containing guest identity data used when creating comments or replies in guest mode.';
$overrides['LakM\Commenter\Data\GuestData::$name'] = 'Guest display name.';
$overrides['LakM\Commenter\Data\GuestData::$email'] = 'Guest email address.';
$overrides['LakM\Commenter\Data\GuestData::$ip_address'] = 'Guest IP address; defaults to the current request IP.';
$overrides['LakM\Commenter\Data\GuestData::fromArray'] = 'Create guest data from an array, defaulting the IP address to the current request IP.';
$overrides['LakM\Commenter\Data\GuestData::toArray'] = 'Convert the guest data to an array.';
$overrides['LakM\Commenter\Data\GuestData::toLivewire'] = 'Serialize the guest data for Livewire.';
$overrides['LakM\Commenter\Data\GuestData::fromLivewire'] = 'Restore guest data from Livewire state.';

$overrides['LakM\Commenter\Data\UserData'] = 'Data transfer object containing a commenter\'s name, email, and profile photo URL.';
$overrides['LakM\Commenter\Data\UserData::$name'] = 'Commenter display name.';
$overrides['LakM\Commenter\Data\UserData::$email'] = 'Commenter email address.';
$overrides['LakM\Commenter\Data\UserData::$photo'] = 'Commenter photo URL.';
$overrides['LakM\Commenter\Data\UserData::toLivewire'] = 'Serialize the user data for Livewire.';
$overrides['LakM\Commenter\Data\UserData::fromLivewire'] = 'Restore user data from Livewire state.';

$overrides['LakM\Commenter\Enums\Sort'] = 'Sorting options supported by comment and reply queries.';
$overrides['LakM\Commenter\Enums\Sort::TOP'] = 'Order by computed score, highest first.';
$overrides['LakM\Commenter\Enums\Sort::LATEST'] = 'Order by newest first.';
$overrides['LakM\Commenter\Enums\Sort::OLDEST'] = 'Order by oldest first.';
$overrides['LakM\Commenter\Enums\Sort::REPLIES'] = 'Order by reply count, highest first.';

// Policies

$overrides['LakM\Commenter\Policies\CommentPolicy'] = 'Default policy governing comment create, update, and delete permissions.';
$overrides['LakM\Commenter\Policies\CommentPolicy::create'] = 'Determine if the current user can create comments.';
$overrides['LakM\Commenter\Policies\CommentPolicy::update'] = 'Determine if the user can update the given comment.';
$overrides['LakM\Commenter\Policies\CommentPolicy::delete'] = 'Determine if the user can delete the given comment.';

$overrides['LakM\Commenter\Policies\ReplyPolicy'] = 'Default policy governing reply create, update, and delete permissions.';
$overrides['LakM\Commenter\Policies\ReplyPolicy::create'] = 'Determine if the current user can create replies.';
$overrides['LakM\Commenter\Policies\ReplyPolicy::update'] = 'Determine if the user can update the given reply.';
$overrides['LakM\Commenter\Policies\ReplyPolicy::delete'] = 'Determine if the user can delete the given reply.';

$overrides['LakM\Commenter\Policies\PinMessagePolicy'] = 'Default policy for pinning comments and replies. Denies by default.';
$overrides['LakM\Commenter\Policies\PinMessagePolicy::pin'] = 'Determine if the user can pin the given message.';

// Reactions & secure guest mode

$overrides['LakM\Commenter\Reactions\ReactionContract'] = 'Base class for reaction handlers. Creates and queries reactions for a message.';
$overrides['LakM\Commenter\Reactions\ReactionContract::createReaction'] = 'Persist a new reaction for the message and current owner.';
$overrides['LakM\Commenter\Reactions\ReactionContract::reactionBuilder'] = 'Get the reaction query builder for the message.';

$overrides['LakM\Commenter\Reactions\Reaction'] = 'Generic reaction handler that toggles a reaction on and off.';
$overrides['LakM\Commenter\Reactions\Reaction::handle'] = 'Toggle the reaction for the message.';
$overrides['LakM\Commenter\Reactions\Like'] = 'Handles `like` reactions and removes any existing dislike.';
$overrides['LakM\Commenter\Reactions\Like::handle'] = 'Toggle the like reaction for the message.';
$overrides['LakM\Commenter\Reactions\Dislike'] = 'Handles `dislike` reactions and removes any existing like.';
$overrides['LakM\Commenter\Reactions\Dislike::handle'] = 'Toggle the dislike reaction for the message.';
$overrides['LakM\Commenter\Reactions\ReactionManager'] = 'Dispatches reaction handling to the appropriate handler class.';
$overrides['LakM\Commenter\Reactions\ReactionManager::handle'] = 'Handle a reaction type for a message, defaulting to the generic reaction handler.';

$overrides['LakM\Commenter\Facades\SecureGuestMode'] = 'Facade for `SecureGuestModeManager`.';
$overrides['LakM\Commenter\Facades\SecureGuestMode::getFacadeAccessor'] = 'Get the facade accessor.';

$overrides['LakM\Commenter\SecureGuestModeManager'] = 'Manages secure guest mode authentication and verification links.';
$overrides['LakM\Commenter\SecureGuestModeManager::enabled'] = 'Check whether secure guest mode is enabled in config.';
$overrides['LakM\Commenter\SecureGuestModeManager::allowed'] = 'Check whether the current request is allowed to interact in guest mode.';
$overrides['LakM\Commenter\SecureGuestModeManager::user'] = 'Get the currently authenticated guest, if any.';
$overrides['LakM\Commenter\SecureGuestModeManager::logOut'] = 'Log out the guest and invalidate the session.';
$overrides['LakM\Commenter\SecureGuestModeManager::sendLink'] = 'Send a passwordless verification link to a guest email address.';
$overrides['LakM\Commenter\SecureGuestModeManager::createGuest'] = 'Create or update a guest record by email.';
$overrides['LakM\Commenter\SecureGuestModeManager::limitLinkSending'] = 'Apply the rate limiter for sending guest verification links.';
$overrides['LakM\Commenter\SecureGuestModeManager::availableIn'] = 'Get the seconds remaining before another verification link can be sent.';
$overrides['LakM\Commenter\SecureGuestModeManager::toLivewire'] = 'Serialize the manager state for Livewire.';
$overrides['LakM\Commenter\SecureGuestModeManager::fromLivewire'] = 'Restore the manager from Livewire state.';

// Utilities & exceptions

$overrides['LakM\Commenter\ModelResolver'] = 'Resolves configured Commenter model classes and query instances.';
$overrides['LakM\Commenter\ModelResolver::commentClass'] = 'Get the configured comment model class name.';
$overrides['LakM\Commenter\ModelResolver::commentModel'] = 'Get a new comment model instance from the container.';
$overrides['LakM\Commenter\ModelResolver::commentQuery'] = 'Get a new query for the configured comment model.';
$overrides['LakM\Commenter\ModelResolver::replyClass'] = 'Get the reply model class name.';
$overrides['LakM\Commenter\ModelResolver::replyModel'] = 'Get a new reply model instance from the container.';
$overrides['LakM\Commenter\ModelResolver::replyQuery'] = 'Get a new query for the reply model.';
$overrides['LakM\Commenter\ModelResolver::guestClass'] = 'Get the configured guest model class name.';
$overrides['LakM\Commenter\ModelResolver::guestModel'] = 'Get a new guest model instance from the container.';
$overrides['LakM\Commenter\ModelResolver::guestQuery'] = 'Get a new query for the guest model.';
$overrides['LakM\Commenter\ModelResolver::reactionClass'] = 'Get the configured reaction model class name.';
$overrides['LakM\Commenter\ModelResolver::reactionModel'] = 'Get a new reaction model instance from the container.';
$overrides['LakM\Commenter\ModelResolver::reactionQuery'] = 'Get a new query for the reaction model.';
$overrides['LakM\Commenter\ModelResolver::userClass'] = 'Get the configured commenter user model class name.';
$overrides['LakM\Commenter\ModelResolver::userModel'] = 'Get a new user model instance from the container.';
$overrides['LakM\Commenter\ModelResolver::userQuery'] = 'Get a new query for the commenter user model.';

$overrides['LakM\Commenter\Helpers'] = 'Static helper methods for model validation, guards, themes, pins, reactions, and view names.';
$overrides['LakM\Commenter\Helpers::checkCommentableModelValidity'] = 'Ensure a model implements `CommentableContract`.';
$overrides['LakM\Commenter\Helpers::checkCommenterModelValidity'] = 'Ensure a model implements `CommenterContract`.';
$overrides['LakM\Commenter\Helpers::isDefaultTheme'] = 'Check whether the default theme is configured.';
$overrides['LakM\Commenter\Helpers::isGithubTheme'] = 'Check whether the GitHub theme is configured.';
$overrides['LakM\Commenter\Helpers::isModernTheme'] = 'Check whether the modern theme is configured.';
$overrides['LakM\Commenter\Helpers::getAuthGuard'] = 'Get the active auth guard, including the guest guard when secure guest mode is enabled.';
$overrides['LakM\Commenter\Helpers::canPinMsg'] = 'Check whether the current user can pin the given message and whether pinning is enabled.';
$overrides['LakM\Commenter\Helpers::getReactionEmoji'] = 'Get the configured emoji for a reaction type.';
$overrides['LakM\Commenter\Helpers::getLivewireViewString'] = 'Build the package view name for a Livewire view.';

$overrides['LakM\Commenter\ValidationRules'] = 'Resolves validation rules for creating and updating comments, with customizable callbacks.';
$overrides['LakM\Commenter\ValidationRules::get'] = 'Get validation rules for a `create` or `update` operation.';
$overrides['LakM\Commenter\ValidationRules::createCommentUsing'] = 'Register a custom callback for comment creation validation rules.';
$overrides['LakM\Commenter\ValidationRules::updateCommentUsing'] = 'Register a custom callback for comment update validation rules.';

$overrides['LakM\Commenter\Purifier'] = 'Sanitizes user-supplied HTML into a safe, allowed subset of tags.';
$overrides['LakM\Commenter\Purifier::clean'] = 'Sanitize a string or array of strings for safe HTML output.';

$overrides['LakM\Commenter\GuestModeRateLimiter'] = 'Rate limits guest verification link requests by email address.';
$overrides['LakM\Commenter\GuestModeRateLimiter::$decaySeconds'] = 'Decay window in seconds for link rate limiting.';
$overrides['LakM\Commenter\GuestModeRateLimiter::$maxAttempts'] = 'Maximum verification link attempts per decay window.';
$overrides['LakM\Commenter\GuestModeRateLimiter::limiter'] = 'Attempt to send a verification link under the configured rate limit.';

$overrides['LakM\Commenter\Exceptions\CommentLimitExceededException'] = 'Thrown when a commentable model\'s comment limit is exceeded.';
$overrides['LakM\Commenter\Exceptions\CommentLimitExceededException::make'] = 'Create an exception for the given model name and limit.';
$overrides['LakM\Commenter\Exceptions\ReplyLimitExceededException'] = 'Thrown when a reply limit is exceeded.';
$overrides['LakM\Commenter\Exceptions\ReplyLimitExceededException::make'] = 'Create an exception for the given reply limit.';
$overrides['LakM\Commenter\Exceptions\InvalidModelException'] = 'Thrown when a model does not implement the required Commenter contract.';
$overrides['LakM\Commenter\Exceptions\InvalidModelException::make'] = 'Create an exception with the given message.';
$overrides['LakM\Commenter\Exceptions\InvalidEditorIDException'] = 'Thrown when an invalid editor UUID is provided.';
$overrides['LakM\Commenter\Exceptions\InvalidEditorIDException::make'] = 'Create an exception describing the invalid editor ID.';

return $overrides;
