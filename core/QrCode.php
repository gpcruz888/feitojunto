<?php
/**
 * QR Code (SVG) — feito.
 * Gerador mínimo de QR Code (modo byte, correção de erro nível M) para
 * exibir a chave da verificação em duas etapas sem enviar o segredo a
 * serviços externos. Baseado no algoritmo de referência de Project Nayuki.
 */
class QrCode {
    // Tabelas para o nível M, índice = versão (1..40)
    private const ECC_PER_BLOCK = [-1, 10, 16, 26, 18, 24, 16, 18, 22, 22, 26, 30, 22, 22, 24, 24, 28, 28, 26, 26, 26, 26, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28];
    private const NUM_BLOCKS = [-1, 1, 1, 1, 2, 2, 4, 4, 4, 5, 5, 5, 8, 9, 9, 10, 10, 11, 13, 14, 16, 17, 17, 18, 20, 21, 23, 25, 26, 28, 29, 31, 33, 35, 37, 38, 40, 43, 45, 47, 49];
    private const FORMAT_ECC_BITS = 0; // nível M

    private int $version;
    private int $size;
    private array $modules = [];
    private array $isFunction = [];

    /** Gera o SVG do QR Code para o texto informado. */
    public static function svg(string $text, int $scale = 6, string $dark = '#000', string $light = '#fff'): string {
        $qr = new self($text);
        return $qr->toSvg($scale, $dark, $light);
    }

    /** Matriz de módulos (true = escuro), usada nos testes. */
    public static function matrix(string $text, ?int $forceMask = null): array {
        $qr = new self($text, $forceMask);
        return $qr->modules;
    }

    private function __construct(string $text, ?int $forceMask = null) {
        $data = array_values(unpack('C*', $text) ?: []);
        $len = count($data);

        $version = 0;
        for ($v = 1; $v <= 40; $v++) {
            $capacityBits = $this->numDataCodewords($v) * 8;
            $usedBits = 4 + ($v < 10 ? 8 : 16) + $len * 8;
            if ($usedBits <= $capacityBits) {
                $version = $v;
                break;
            }
        }
        if ($version === 0) {
            throw new InvalidArgumentException('Texto longo demais para QR Code.');
        }

        $this->version = $version;
        $this->size = $version * 4 + 17;

        // Monta o fluxo de bits: modo byte + contagem + dados
        $bits = [];
        $this->appendBits($bits, 0x4, 4);
        $this->appendBits($bits, $len, $version < 10 ? 8 : 16);
        foreach ($data as $byte) {
            $this->appendBits($bits, $byte, 8);
        }
        $capacityBits = $this->numDataCodewords($version) * 8;
        $this->appendBits($bits, 0, min(4, $capacityBits - count($bits)));
        $this->appendBits($bits, 0, (8 - count($bits) % 8) % 8);
        for ($pad = 0xEC; count($bits) < $capacityBits; $pad ^= 0xEC ^ 0x11) {
            $this->appendBits($bits, $pad, 8);
        }

        $codewords = array_fill(0, intdiv(count($bits), 8), 0);
        foreach ($bits as $i => $bit) {
            $codewords[$i >> 3] |= $bit << (7 - ($i & 7));
        }

        $allCodewords = $this->addEccAndInterleave($codewords);

        $row = array_fill(0, $this->size, false);
        $this->modules = array_fill(0, $this->size, $row);
        $this->isFunction = array_fill(0, $this->size, $row);

        $this->drawFunctionPatterns();
        $this->drawCodewords($allCodewords);

        if ($forceMask !== null) {
            $mask = $forceMask;
        } else {
            $mask = 0;
            $minPenalty = PHP_INT_MAX;
            for ($m = 0; $m < 8; $m++) {
                $this->applyMask($m);
                $this->drawFormatBits($m);
                $penalty = $this->penaltyScore();
                if ($penalty < $minPenalty) {
                    $mask = $m;
                    $minPenalty = $penalty;
                }
                $this->applyMask($m); // desfaz (XOR)
            }
        }
        $this->applyMask($mask);
        $this->drawFormatBits($mask);
        $this->isFunction = [];
    }

    private function toSvg(int $scale, string $dark, string $light): string {
        $border = 4;
        $dim = $this->size + $border * 2;
        $path = '';
        for ($y = 0; $y < $this->size; $y++) {
            for ($x = 0; $x < $this->size; $x++) {
                if ($this->modules[$y][$x]) {
                    $path .= 'M' . ($x + $border) . ',' . ($y + $border) . 'h1v1h-1z';
                }
            }
        }
        $px = $dim * $scale;
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $dim . ' ' . $dim . '" width="' . $px . '" height="' . $px . '" shape-rendering="crispEdges" role="img" aria-label="QR Code">'
            . '<rect width="100%" height="100%" fill="' . htmlspecialchars($light, ENT_QUOTES) . '"/>'
            . '<path d="' . $path . '" fill="' . htmlspecialchars($dark, ENT_QUOTES) . '"/>'
            . '</svg>';
    }

    private function appendBits(array &$bits, int $value, int $length): void {
        for ($i = $length - 1; $i >= 0; $i--) {
            $bits[] = ($value >> $i) & 1;
        }
    }

    private function numRawDataModules(int $ver): int {
        $result = (16 * $ver + 128) * $ver + 64;
        if ($ver >= 2) {
            $numAlign = intdiv($ver, 7) + 2;
            $result -= (25 * $numAlign - 10) * $numAlign - 55;
            if ($ver >= 7) {
                $result -= 36;
            }
        }
        return $result;
    }

    private function numDataCodewords(int $ver): int {
        return intdiv($this->numRawDataModules($ver), 8) - self::ECC_PER_BLOCK[$ver] * self::NUM_BLOCKS[$ver];
    }

    private function addEccAndInterleave(array $data): array {
        $ver = $this->version;
        $numBlocks = self::NUM_BLOCKS[$ver];
        $blockEccLen = self::ECC_PER_BLOCK[$ver];
        $rawCodewords = intdiv($this->numRawDataModules($ver), 8);
        $numShortBlocks = $numBlocks - $rawCodewords % $numBlocks;
        $shortBlockLen = intdiv($rawCodewords, $numBlocks);

        $divisor = $this->reedSolomonDivisor($blockEccLen);
        $blocks = [];
        $k = 0;
        for ($i = 0; $i < $numBlocks; $i++) {
            $datLen = $shortBlockLen - $blockEccLen + ($i < $numShortBlocks ? 0 : 1);
            $dat = array_slice($data, $k, $datLen);
            $k += $datLen;
            $ecc = $this->reedSolomonRemainder($dat, $divisor);
            if ($i < $numShortBlocks) {
                $dat[] = 0;
            }
            $blocks[] = array_merge($dat, $ecc);
        }

        $result = [];
        $blockLen = count($blocks[0]);
        for ($i = 0; $i < $blockLen; $i++) {
            foreach ($blocks as $j => $block) {
                if ($i !== $shortBlockLen - $blockEccLen || $j >= $numShortBlocks) {
                    $result[] = $block[$i];
                }
            }
        }
        return $result;
    }

    private function reedSolomonDivisor(int $degree): array {
        $result = array_fill(0, $degree, 0);
        $result[$degree - 1] = 1;
        $root = 1;
        for ($i = 0; $i < $degree; $i++) {
            for ($j = 0; $j < $degree; $j++) {
                $result[$j] = $this->gfMultiply($result[$j], $root);
                if ($j + 1 < $degree) {
                    $result[$j] ^= $result[$j + 1];
                }
            }
            $root = $this->gfMultiply($root, 0x02);
        }
        return $result;
    }

    private function reedSolomonRemainder(array $data, array $divisor): array {
        $result = array_fill(0, count($divisor), 0);
        foreach ($data as $b) {
            $factor = $b ^ array_shift($result);
            $result[] = 0;
            foreach ($divisor as $i => $coef) {
                $result[$i] ^= $this->gfMultiply($coef, $factor);
            }
        }
        return $result;
    }

    private function gfMultiply(int $x, int $y): int {
        $z = 0;
        for ($i = 7; $i >= 0; $i--) {
            $z = (($z << 1) ^ (($z >> 7) * 0x11D)) & 0xFF;
            $z ^= (($y >> $i) & 1) * $x;
        }
        return $z;
    }

    private function setFunctionModule(int $x, int $y, bool $dark): void {
        $this->modules[$y][$x] = $dark;
        $this->isFunction[$y][$x] = true;
    }

    private function drawFunctionPatterns(): void {
        $size = $this->size;
        for ($i = 0; $i < $size; $i++) {
            $this->setFunctionModule(6, $i, $i % 2 === 0);
            $this->setFunctionModule($i, 6, $i % 2 === 0);
        }

        $this->drawFinderPattern(3, 3);
        $this->drawFinderPattern($size - 4, 3);
        $this->drawFinderPattern(3, $size - 4);

        $positions = $this->alignmentPatternPositions();
        $num = count($positions);
        for ($i = 0; $i < $num; $i++) {
            for ($j = 0; $j < $num; $j++) {
                if (($i === 0 && $j === 0) || ($i === 0 && $j === $num - 1) || ($i === $num - 1 && $j === 0)) {
                    continue;
                }
                $this->drawAlignmentPattern($positions[$i], $positions[$j]);
            }
        }

        $this->drawFormatBits(0);
        $this->drawVersion();
    }

    private function drawFinderPattern(int $x, int $y): void {
        for ($dy = -4; $dy <= 4; $dy++) {
            for ($dx = -4; $dx <= 4; $dx++) {
                $dist = max(abs($dx), abs($dy));
                $xx = $x + $dx;
                $yy = $y + $dy;
                if ($xx >= 0 && $xx < $this->size && $yy >= 0 && $yy < $this->size) {
                    $this->setFunctionModule($xx, $yy, $dist !== 2 && $dist !== 4);
                }
            }
        }
    }

    private function drawAlignmentPattern(int $x, int $y): void {
        for ($dy = -2; $dy <= 2; $dy++) {
            for ($dx = -2; $dx <= 2; $dx++) {
                $this->setFunctionModule($x + $dx, $y + $dy, max(abs($dx), abs($dy)) !== 1);
            }
        }
    }

    private function alignmentPatternPositions(): array {
        $ver = $this->version;
        if ($ver === 1) {
            return [];
        }
        $numAlign = intdiv($ver, 7) + 2;
        $step = intdiv($ver * 8 + $numAlign * 3 + 5, $numAlign * 4 - 4) * 2;
        $result = [];
        for ($i = 0, $pos = $this->size - 7; $i < $numAlign - 1; $i++, $pos -= $step) {
            array_unshift($result, $pos);
        }
        array_unshift($result, 6);
        return $result;
    }

    private function drawFormatBits(int $mask): void {
        $data = (self::FORMAT_ECC_BITS << 3) | $mask;
        $rem = $data;
        for ($i = 0; $i < 10; $i++) {
            $rem = ($rem << 1) ^ (($rem >> 9) * 0x537);
        }
        $bits = (($data << 10) | $rem) ^ 0x5412;
        $bit = static fn(int $i): bool => (($bits >> $i) & 1) !== 0;
        $size = $this->size;

        for ($i = 0; $i <= 5; $i++) {
            $this->setFunctionModule(8, $i, $bit($i));
        }
        $this->setFunctionModule(8, 7, $bit(6));
        $this->setFunctionModule(8, 8, $bit(7));
        $this->setFunctionModule(7, 8, $bit(8));
        for ($i = 9; $i < 15; $i++) {
            $this->setFunctionModule(14 - $i, 8, $bit($i));
        }

        for ($i = 0; $i < 8; $i++) {
            $this->setFunctionModule($size - 1 - $i, 8, $bit($i));
        }
        for ($i = 8; $i < 15; $i++) {
            $this->setFunctionModule(8, $size - 15 + $i, $bit($i));
        }
        $this->setFunctionModule(8, $size - 8, true);
    }

    private function drawVersion(): void {
        if ($this->version < 7) {
            return;
        }
        $rem = $this->version;
        for ($i = 0; $i < 12; $i++) {
            $rem = ($rem << 1) ^ (($rem >> 11) * 0x1F25);
        }
        $bits = ($this->version << 12) | $rem;
        for ($i = 0; $i < 18; $i++) {
            $dark = (($bits >> $i) & 1) !== 0;
            $a = $this->size - 11 + $i % 3;
            $b = intdiv($i, 3);
            $this->setFunctionModule($a, $b, $dark);
            $this->setFunctionModule($b, $a, $dark);
        }
    }

    private function drawCodewords(array $data): void {
        $size = $this->size;
        $totalBits = count($data) * 8;
        $i = 0;
        for ($right = $size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5;
            }
            for ($vert = 0; $vert < $size; $vert++) {
                for ($j = 0; $j < 2; $j++) {
                    $x = $right - $j;
                    $upward = (($right + 1) & 2) === 0;
                    $y = $upward ? $size - 1 - $vert : $vert;
                    if (!$this->isFunction[$y][$x] && $i < $totalBits) {
                        $this->modules[$y][$x] = (($data[$i >> 3] >> (7 - ($i & 7))) & 1) !== 0;
                        $i++;
                    }
                }
            }
        }
    }

    private function applyMask(int $mask): void {
        for ($y = 0; $y < $this->size; $y++) {
            for ($x = 0; $x < $this->size; $x++) {
                $invert = match ($mask) {
                    0 => ($x + $y) % 2 === 0,
                    1 => $y % 2 === 0,
                    2 => $x % 3 === 0,
                    3 => ($x + $y) % 3 === 0,
                    4 => (intdiv($x, 3) + intdiv($y, 2)) % 2 === 0,
                    5 => ($x * $y) % 2 + ($x * $y) % 3 === 0,
                    6 => (($x * $y) % 2 + ($x * $y) % 3) % 2 === 0,
                    7 => ((($x + $y) % 2) + ($x * $y) % 3) % 2 === 0,
                };
                if ($invert && !$this->isFunction[$y][$x]) {
                    $this->modules[$y][$x] = !$this->modules[$y][$x];
                }
            }
        }
    }

    /** Penalidade simplificada (regras 1, 2 e 4 da norma) para escolher a máscara. */
    private function penaltyScore(): int {
        $size = $this->size;
        $m = $this->modules;
        $penalty = 0;

        for ($y = 0; $y < $size; $y++) {
            $runColor = null;
            $run = 0;
            for ($x = 0; $x < $size; $x++) {
                if ($m[$y][$x] === $runColor) {
                    $run++;
                    if ($run === 5) $penalty += 3; elseif ($run > 5) $penalty++;
                } else {
                    $runColor = $m[$y][$x];
                    $run = 1;
                }
            }
        }
        for ($x = 0; $x < $size; $x++) {
            $runColor = null;
            $run = 0;
            for ($y = 0; $y < $size; $y++) {
                if ($m[$y][$x] === $runColor) {
                    $run++;
                    if ($run === 5) $penalty += 3; elseif ($run > 5) $penalty++;
                } else {
                    $runColor = $m[$y][$x];
                    $run = 1;
                }
            }
        }

        $dark = 0;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($m[$y][$x]) {
                    $dark++;
                }
                if ($x < $size - 1 && $y < $size - 1) {
                    $c = $m[$y][$x];
                    if ($c === $m[$y][$x + 1] && $c === $m[$y + 1][$x] && $c === $m[$y + 1][$x + 1]) {
                        $penalty += 3;
                    }
                }
            }
        }
        $total = $size * $size;
        $k = intdiv(abs($dark * 20 - $total * 10) + $total - 1, $total) - 1;
        $penalty += max(0, $k) * 10;
        return $penalty;
    }
}
