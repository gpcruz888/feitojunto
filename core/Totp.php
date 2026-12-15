<?php
/**
 * TOTP (RFC 6238) — feito.
 * Verificação em duas etapas compatível com Google Authenticator, Authy,
 * 1Password, Microsoft Authenticator etc. Sem dependências externas.
 */
class Totp {
    public const DIGITS = 6;
    public const PERIOD = 30;
    private const BASE32 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    // Alfabeto dos códigos de recuperação sem caracteres ambíguos (0/O, 1/I/L)
    private const RECOVERY_ALPHABET = 'abcdefghjkmnpqrstuvwxyz23456789';

    /** Gera um segredo aleatório de 160 bits codificado em Base32. */
    public static function generateSecret(): string {
        return self::base32Encode(random_bytes(20));
    }

    /** Monta a URI otpauth:// usada no QR Code. */
    public static function provisioningUri(string $secret, string $account, string $issuer = 'feito.'): string {
        $label = rawurlencode($issuer) . ':' . rawurlencode($account);
        return 'otpauth://totp/' . $label
            . '?secret=' . $secret
            . '&issuer=' . rawurlencode($issuer)
            . '&algorithm=SHA1&digits=' . self::DIGITS . '&period=' . self::PERIOD;
    }

    /** Formata o segredo em grupos de 4 para digitação manual. */
    public static function formatSecret(string $secret): string {
        return trim(chunk_split($secret, 4, ' '));
    }

    /** Calcula o código para um passo de tempo específico. */
    public static function codeAt(string $secret, int $step): string {
        $key = self::base32Decode($secret);
        $counter = pack('N2', ($step >> 32) & 0xFFFFFFFF, $step & 0xFFFFFFFF);
        $hash = hash_hmac('sha1', $counter, $key, true);
        $offset = ord($hash[19]) & 0x0F;
        $value = ((ord($hash[$offset]) & 0x7F) << 24)
            | (ord($hash[$offset + 1]) << 16)
            | (ord($hash[$offset + 2]) << 8)
            | ord($hash[$offset + 3]);
        return str_pad((string)($value % (10 ** self::DIGITS)), self::DIGITS, '0', STR_PAD_LEFT);
    }

    public static function currentStep(?int $time = null): int {
        return intdiv($time ?? time(), self::PERIOD);
    }

    /**
     * Verifica o código aceitando ±1 passo (tolerância de relógio) e recusa
     * passos já usados ($lastStep), impedindo a reutilização do mesmo código.
     * Retorna o passo aceito ou null.
     */
    public static function verify(string $secret, string $code, ?int $lastStep = null, ?int $time = null): ?int {
        $code = preg_replace('/\D/', '', $code) ?? '';
        if (strlen($code) !== self::DIGITS || $secret === '') {
            return null;
        }
        $current = self::currentStep($time);
        $matched = null;
        for ($offset = -1; $offset <= 1; $offset++) {
            $step = $current + $offset;
            // Compara todos os passos para manter tempo constante
            if (hash_equals(self::codeAt($secret, $step), $code) && $matched === null) {
                $matched = $step;
            }
        }
        if ($matched === null || ($lastStep !== null && $matched <= $lastStep)) {
            return null;
        }
        return $matched;
    }

    /** Gera códigos de recuperação de uso único no formato xxxxx-xxxxx. */
    public static function generateRecoveryCodes(int $count = 8): array {
        $codes = [];
        $max = strlen(self::RECOVERY_ALPHABET) - 1;
        while (count($codes) < $count) {
            $raw = '';
            for ($i = 0; $i < 10; $i++) {
                $raw .= self::RECOVERY_ALPHABET[random_int(0, $max)];
            }
            $codes[] = substr($raw, 0, 5) . '-' . substr($raw, 5);
        }
        return array_values(array_unique($codes));
    }

    public static function normalizeRecoveryCode(string $code): string {
        return preg_replace('/[^a-z0-9]/', '', strtolower($code)) ?? '';
    }

    public static function hashRecoveryCode(string $code): string {
        return hash('sha256', self::normalizeRecoveryCode($code));
    }

    /**
     * Procura o código entre os hashes salvos. Retorna a lista restante
     * (sem o código usado) ou null se o código não existir.
     */
    public static function consumeRecoveryCode(string $code, array $hashes): ?array {
        $normalized = self::normalizeRecoveryCode($code);
        if (strlen($normalized) !== 10) {
            return null;
        }
        $candidate = hash('sha256', $normalized);
        $found = null;
        foreach ($hashes as $index => $hash) {
            if (is_string($hash) && hash_equals($hash, $candidate) && $found === null) {
                $found = $index;
            }
        }
        if ($found === null) {
            return null;
        }
        unset($hashes[$found]);
        return array_values($hashes);
    }

    public static function base32Encode(string $data): string {
        $bits = '';
        foreach (str_split($data) as $char) {
            $bits .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }
        $out = '';
        foreach (str_split($bits, 5) as $chunk) {
            $out .= self::BASE32[bindec(str_pad($chunk, 5, '0'))];
        }
        return $out;
    }

    public static function base32Decode(string $data): string {
        $data = strtoupper(preg_replace('/[\s=-]/', '', $data) ?? '');
        $bits = '';
        foreach (str_split($data) as $char) {
            $pos = strpos(self::BASE32, $char);
            if ($pos === false) {
                return '';
            }
            $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }
        $out = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $out .= chr(bindec($byte));
            }
        }
        return $out;
    }
}
