<?php

declare(strict_types=1);

namespace Courier\Bulk\BulkListUsersResponse\Item;

/**
 * Whether this user's message was handed to the send pipeline, not whether it was delivered. PENDING: not processed yet. ENQUEUED: the message was created, and this is final for the bulk record, so read delivery status from `GET /messages/{message_id}` with the user's `messageId`. ERROR: the message couldn't be created.
 */
enum Status: string
{
    case PENDING = 'PENDING';

    case ENQUEUED = 'ENQUEUED';

    case ERROR = 'ERROR';
}
