<?php
/**
 * 2026 Control Alt Delete BV
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 *
 * You may not use this file except in compliance with the License.
 *
 * @author    Control Alt Delete <info@controlaltdelete.dev>
 * @copyright 2026 Control Alt Delete BV
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */

namespace Icepay\Icepay\Service;

if (!defined('_PS_VERSION_')) {
    exit;
}

final class SecretEncryptor
{
    public function encrypt(string $plainText): string
    {
        if ('' === $plainText) {
            return '';
        }

        return $this->createEncryption()->encrypt($plainText);
    }

    public function decrypt(string $storedValue): string
    {
        if ('' === $storedValue) {
            return '';
        }

        $decrypted = $this->createEncryption()->decrypt($storedValue);

        return false === $decrypted ? $storedValue : $decrypted;
    }

    public function isEncrypted(string $storedValue): bool
    {
        return '' !== $storedValue && false !== $this->createEncryption()->decrypt($storedValue);
    }

    private function createEncryption(): \PhpEncryption
    {
        return new \PhpEncryption(_NEW_COOKIE_KEY_);
    }
}
