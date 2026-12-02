<?php

declare(strict_types=1);

namespace Courier\Users\Tokens;

use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Concerns\SdkParams;
use Courier\Core\Contracts\BaseModel;

/**
 * Replaces a user's device tokens with the list you send. Every stored token that isn't in the list is deleted. To add or update one token and keep the rest, use `PUT /users/{user_id}/tokens/{token}`.
 *
 * @see Courier\Services\Users\TokensService::addMultiple()
 *
 * @phpstan-import-type UserTokenShape from \Courier\Users\Tokens\UserToken
 *
 * @phpstan-type TokenAddMultipleParamsShape = array{
 *   tokens: list<UserToken|UserTokenShape>
 * }
 */
final class TokenAddMultipleParams implements BaseModel
{
    /** @use SdkModel<TokenAddMultipleParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Every device token the user should have after this call.
     *
     * @var list<UserToken> $tokens
     */
    #[Required(list: UserToken::class)]
    public array $tokens;

    /**
     * `new TokenAddMultipleParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TokenAddMultipleParams::with(tokens: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TokenAddMultipleParams)->withTokens(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<UserToken|UserTokenShape> $tokens
     */
    public static function with(array $tokens): self
    {
        $self = new self;

        $self['tokens'] = $tokens;

        return $self;
    }

    /**
     * Every device token the user should have after this call.
     *
     * @param list<UserToken|UserTokenShape> $tokens
     */
    public function withTokens(array $tokens): self
    {
        $self = clone $this;
        $self['tokens'] = $tokens;

        return $self;
    }
}
