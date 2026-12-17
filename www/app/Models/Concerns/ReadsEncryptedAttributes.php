<?php

namespace App\Models\Concerns;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\DB;

/**
 * encrypted キャスト属性の安全な読み取り（APP_KEY 不一致時の MAC エラー回避）。
 */
trait ReadsEncryptedAttributes
{
    public function readEncryptedAttribute(string $attribute): ?string
    {
        if (! $this->exists) {
            return null;
        }

        try {
            $value = $this->getAttribute($attribute);
        } catch (DecryptException) {
            return null;
        }

        if (! is_string($value) || $value === '') {
            return null;
        }

        return $value;
    }

    public function encryptedAttributeStored(string $attribute): bool
    {
        if (! $this->exists) {
            return false;
        }

        $raw = $this->getRawOriginal($attribute);

        return $raw !== null && $raw !== '';
    }

    public function encryptedAttributeUnreadable(string $attribute): bool
    {
        return $this->encryptedAttributeStored($attribute)
            && $this->readEncryptedAttribute($attribute) === null;
    }

    /**
     * encrypted 属性を平文で置換する。
     *
     * 復号不能な ciphertext が original に残っていると、save() 時の
     * originalIsEquivalent() が DecryptException で 500 になるため、
     * 先に DB / original を null 化してから setAttribute する。
     *
     * 複数属性を連続で置換する場合に備え、setRawAttributes 全体 sync は使わない
     *（他属性の in-memory 値を original に固定して dirty 判定から外す事故を防ぐ）。
     */
    public function replaceEncryptedAttribute(string $attribute, ?string $plainValue): void
    {
        if ($this->exists && $this->encryptedAttributeUnreadable($attribute)) {
            DB::table($this->getTable())
                ->where($this->getKeyName(), $this->getKey())
                ->update([$attribute => null]);

            $this->attributes[$attribute] = null;
            if (property_exists($this, 'attributeCastCache') && is_array($this->attributeCastCache ?? null)) {
                unset($this->attributeCastCache[$attribute]);
            }
            $this->syncOriginalAttribute($attribute);
        }

        $this->setAttribute($attribute, $plainValue);
    }
}
