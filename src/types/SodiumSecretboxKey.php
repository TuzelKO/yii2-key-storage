<?php

namespace tuzelko\yii\keystorage\types;

/**
 * Legacy name for a 32-byte symmetric key used with sodium_crypto_secretbox.
 *
 * @deprecated Use SymmetricKey256 instead.
 */
class SodiumSecretboxKey extends SymmetricKey256
{
}
