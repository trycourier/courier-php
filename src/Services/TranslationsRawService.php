<?php

declare(strict_types=1);

namespace Courier\Services;

use Courier\Client;
use Courier\Core\Contracts\BaseResponse;
use Courier\Core\Exceptions\APIException;
use Courier\RequestOptions;
use Courier\ServiceContracts\TranslationsRawContract;
use Courier\Translations\TranslationRetrieveParams;
use Courier\Translations\TranslationUpdateParams;

/**
 * Store and retrieve the translation strings Courier uses to render localized template content.
 *
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
final class TranslationsRawService implements TranslationsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Returns the translation strings stored for one domain and locale, for use in localized notification content.
     *
     * @param string $locale The locale you want to retrieve the translations for
     * @param array{domain: string}|TranslationRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieve(
        string $locale,
        array|TranslationRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TranslationRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $domain = $parsed['domain'];
        unset($parsed['domain']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['translations/%1$s/%2$s', $domain, $locale],
            headers: ['Accept' => 'text/plain'],
            options: $options,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * Uploads the translation strings for one domain and locale. Courier uses them to render localized content for recipients in that locale.
     *
     * This replaces the whole `.po` file for the locale: any string left out of the body is removed. To add or change one string, retrieve the current file first and send it back with your change.
     *
     * @param string $locale Path param: The locale you want to retrieve the translations for
     * @param array{domain: string, body: string}|TranslationUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $locale,
        array|TranslationUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TranslationUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $domain = $parsed['domain'];
        unset($parsed['domain']);

        /** @var array<string,mixed> */
        $body = $parsed['body'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['translations/%1$s/%2$s', $domain, $locale],
            headers: ['Content-Type' => 'text/plain'],
            body: array_diff_key($body, array_flip(['domain'])),
            options: $options,
            convert: null,
        );
    }
}
