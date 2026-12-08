<?php

declare(strict_types=1);

namespace Courier\Services;

use Courier\Client;
use Courier\Core\Contracts\BaseResponse;
use Courier\Core\Exceptions\APIException;
use Courier\Core\Util;
use Courier\Messages\MessageContentResponse;
use Courier\Messages\MessageDetails;
use Courier\Messages\MessageGetResponse;
use Courier\Messages\MessageHistoryParams;
use Courier\Messages\MessageHistoryResponse;
use Courier\Messages\MessageListParams;
use Courier\Messages\MessageListResponse;
use Courier\Messages\MessageResendResponse;
use Courier\RequestOptions;
use Courier\ServiceContracts\MessagesRawContract;

/**
 * Look up the messages Courier has accepted, inspect their delivery history and rendered output, and cancel, resend, or archive them.
 *
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
final class MessagesRawService implements MessagesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Returns a sent message's status, recipient, event, and per-provider delivery detail, with timestamps for enqueued, sent, delivered, opened, and clicked. A message held by `delay` returns 404 until it is sent. To stop one, pass the `requestId` the send returned to the cancel endpoint.
     *
     * @param string $messageID a unique identifier associated with the message you wish to retrieve (results from a send)
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MessageGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $messageID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['messages/%1$s', $messageID],
            options: $requestOptions,
            convert: MessageGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns previously sent messages, most recent first, each carrying its status, recipient, channel, and provider. Paged by cursor.
     *
     * @param array{
     *   archived?: bool|null,
     *   cursor?: string|null,
     *   enqueuedAfter?: string|null,
     *   event?: string|null,
     *   list?: string|null,
     *   messageID?: string|null,
     *   notification?: string|null,
     *   provider?: list<string|null>,
     *   recipient?: string|null,
     *   status?: list<string|null>,
     *   tag?: list<string|null>,
     *   tags?: string|null,
     *   tenantID?: string|null,
     *   traceID?: string|null,
     * }|MessageListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MessageListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|MessageListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MessageListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'messages',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'enqueuedAfter' => 'enqueued_after',
                    'messageID' => 'messageId',
                    'tenantID' => 'tenant_id',
                    'traceID' => 'traceId',
                ],
            ),
            options: $options,
            convert: MessageListResponse::class,
        );
    }

    /**
     * @api
     *
     * Cancels a message that is still in the delivery pipeline and returns the message record with its resulting canceled or failed status.
     *
     * @param string $messageID A unique identifier representing the message ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MessageDetails>
     *
     * @throws APIException
     */
    public function cancel(
        string $messageID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['messages/%1$s/cancel', $messageID],
            options: $requestOptions,
            convert: MessageDetails::class,
        );
    }

    /**
     * @api
     *
     * Returns the rendered content Courier delivered for a message, broken out per channel, to confirm what the recipient received.
     *
     * @param string $messageID a unique identifier associated with the message you wish to retrieve (results from a send)
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MessageContentResponse>
     *
     * @throws APIException
     */
    public function content(
        string $messageID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['messages/%1$s/output', $messageID],
            options: $requestOptions,
            convert: MessageContentResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns the ordered event history for a sent message, one entry per status transition with its timestamp.
     *
     * @param string $messageID A unique identifier representing the message ID
     * @param array{type?: string|null}|MessageHistoryParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MessageHistoryResponse>
     *
     * @throws APIException
     */
    public function history(
        string $messageID,
        array|MessageHistoryParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MessageHistoryParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['messages/%1$s/history', $messageID],
            query: $parsed,
            options: $options,
            convert: MessageHistoryResponse::class,
        );
    }

    /**
     * @api
     *
     * Resends a previously sent message to the same recipient and content, returning a new messageId. The original send request is not modified.
     *
     * @param string $messageID a unique identifier representing the message ID of the original message to resend
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MessageResendResponse>
     *
     * @throws APIException
     */
    public function resend(
        string $messageID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['messages/%1$s/resend', $messageID],
            options: $requestOptions,
            convert: MessageResendResponse::class,
        );
    }
}
