<?php

namespace tuzelko\yii\keystorage\types;

/**
 * 256-bit symmetric key for secretbox, XChaCha20-Poly1305, AES-256-GCM,
 * HMAC-SHA-256, and other formats that require 32 raw key bytes.
 *
 * Length is hardcoded so this package does not require ext-sodium just to
 * describe key formats.
 */
class SymmetricKey256 extends FixedLengthKey
{
    public function length(): int
    {
        return 32;
    }
}
