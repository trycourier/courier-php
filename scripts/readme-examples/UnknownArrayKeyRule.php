<?php

declare(strict_types=1);

namespace ReadmeExamples;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Constant\ConstantArrayType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use PHPStan\Type\UnionType;

/**
 * Flags array keys that the SDK's array-shape types don't have, e.g.
 * `message: ['templat' => ...]`.
 *
 * PHPStan treats `array{a?: x, b?: y}` as open, so a misspelled optional key
 * passes its own checks, and the SDK sends unknown keys to the API as-is.
 * This rule closes that gap for README examples: for every array literal
 * passed to an SDK method or constructor whose parameter is an array shape,
 * each key must exist in that shape (or in one member of a union of shapes),
 * recursively.
 *
 * Only used by scripts/readme-examples/phpstan.neon, not by the SDK's own lint.
 *
 * @implements Rule<CallLike>
 */
final class UnknownArrayKeyRule implements Rule
{
    public function getNodeType(): string
    {
        return CallLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->isFirstClassCallable()) {
            return [];
        }

        $method = $this->method($node, $scope);
        if (null === $method) {
            return [];
        }

        $args = $node->getArgs();
        $params = ParametersAcceptorSelector::selectFromArgs($scope, $args, $method->getVariants())->getParameters();

        $errors = [];
        foreach ($args as $i => $arg) {
            if ($arg->unpack) {
                continue;
            }

            $param = null;
            foreach ($params as $j => $candidate) {
                if (null === $arg->name ? $j === $i : $candidate->getName() === $arg->name->toString()) {
                    $param = $candidate;

                    break;
                }
            }

            if (null !== $param) {
                $this->check($scope->getType($arg->value), $param->getType(), $arg->value, '$'.$param->getName(), $errors);
            }
        }

        return $errors;
    }

    private function method(CallLike $node, Scope $scope): ?MethodReflection
    {
        if (($node instanceof Expr\MethodCall || $node instanceof Expr\NullsafeMethodCall) && $node->name instanceof Identifier) {
            return $scope->getMethodReflection($scope->getType($node->var), $node->name->toString());
        }

        if ($node instanceof Expr\StaticCall && $node->class instanceof Name && $node->name instanceof Identifier) {
            return $scope->getMethodReflection(new ObjectType($scope->resolveName($node->class)), $node->name->toString());
        }

        if ($node instanceof Expr\New_ && $node->class instanceof Name) {
            $type = new ObjectType($scope->resolveName($node->class));

            return $type->hasMethod('__construct')->yes() ? $scope->getMethodReflection($type, '__construct') : null;
        }

        return null;
    }

    /**
     * @param list<IdentifierRuleError> $errors
     */
    private function check(Type $given, Type $expected, ?Expr $expr, string $path, array &$errors): void
    {
        $givenArrays = $given->getConstantArrays();
        if (1 !== count($givenArrays)) {
            return;
        }
        $given = $givenArrays[0];

        $shapes = [];
        $openArrays = [];
        foreach ($expected instanceof UnionType ? $expected->getTypes() : [$expected] as $member) {
            if (!$member->isArray()->yes()) {
                continue;
            }
            $constant = $member->getConstantArrays();
            if ($constant) {
                array_push($shapes, ...$constant);
            } else {
                $openArrays[] = $member;
            }
        }

        foreach ($given->getKeyTypes() as $k => $keyType) {
            $valueExpr = $this->itemValue($expr, $keyType->getValue());
            $line = $valueExpr?->getStartLine() ?? $expr?->getStartLine();
            $label = $path.'['.var_export($keyType->getValue(), true).']';

            if ($openArrays) {
                // Something like array<string, X>: any key is fine, check the values.
                $valueTypes = array_map(static fn (Type $t) => $t->getIterableValueType(), $openArrays);
                $this->check($given->getValueTypes()[$k], TypeCombinator::union(...$valueTypes), $valueExpr, $label, $errors);

                continue;
            }

            if (!$shapes) {
                return;
            }

            $matching = array_filter($shapes, static fn (ConstantArrayType $s) => !$s->hasOffsetValueType($keyType)->no());
            if (!$matching) {
                $known = [];
                foreach ($shapes as $shape) {
                    foreach ($shape->getKeyTypes() as $knownKey) {
                        $known[$knownKey->getValue()] = true;
                    }
                }

                $builder = RuleErrorBuilder::message(sprintf(
                    'Unknown key %s in %s. The SDK type has: %s.',
                    var_export($keyType->getValue(), true),
                    $path,
                    implode(', ', array_keys($known)),
                ))->identifier('readmeExamples.unknownArrayKey');

                if (null !== $line) {
                    $builder = $builder->line($line);
                }
                $errors[] = $builder->build();

                continue;
            }

            $valueTypes = array_map(static fn (ConstantArrayType $s) => $s->getOffsetValueType($keyType), $matching);
            $this->check($given->getValueTypes()[$k], TypeCombinator::union(...$valueTypes), $valueExpr, $label, $errors);
        }
    }

    /** The value node of `$key => value` when $expr is an array literal. */
    private function itemValue(?Expr $expr, int|string $key): ?Expr
    {
        if (!$expr instanceof Expr\Array_) {
            return null;
        }

        $next = 0;
        foreach ($expr->items as $item) {
            if (null === $item->key) {
                $itemKey = $next++;
            } elseif ($item->key instanceof Node\Scalar\String_ || $item->key instanceof Node\Scalar\Int_) {
                $itemKey = $item->key->value;
            } else {
                continue;
            }

            if ($itemKey === $key) {
                return $item->value;
            }
        }

        return null;
    }
}
