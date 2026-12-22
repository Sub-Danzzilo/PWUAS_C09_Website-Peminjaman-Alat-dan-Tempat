<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Validator sederhana. Aturan dipisah dengan "|":
 * required, email, min:N (panjang), max:N (panjang), numeric, integer, positive,
 * in:a,b,c, date (Y-m-d), time (HH:MM)
 */
final class Validator
{
    /** @var array<string, string[]> */
    private array $errors = [];
    private bool $sudahJalan = false;

    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $aturan
     * @param array<string, string> $label
     */
    private function __construct(private array $data, private array $aturan, private array $label)
    {
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $aturan
     * @param array<string, string> $label
     */
    public static function make(array $data, array $aturan, array $label = []): self
    {
        return new self($data, $aturan, $label);
    }

    public function fails(): bool
    {
        $this->jalankan();

        return $this->errors !== [];
    }

    /** @return array<string, string[]> */
    public function errors(): array
    {
        $this->jalankan();

        return $this->errors;
    }

    private function jalankan(): void
    {
        if ($this->sudahJalan) {
            return;
        }
        $this->sudahJalan = true;

        foreach ($this->aturan as $field => $daftar) {
            $nilai = $this->data[$field] ?? null;
            $nama = $this->label[$field] ?? str_replace('_', ' ', $field);
            $kosong = $nilai === null || (is_string($nilai) && trim($nilai) === '');

            if ($nilai !== null && !is_scalar($nilai)) {
                $this->errors[$field][] = $nama . ' tidak valid.';
                continue;
            }

            foreach (explode('|', $daftar) as $aturan) {
                [$kode, $arg] = array_pad(explode(':', $aturan, 2), 2, null);

                if ($kode === 'required') {
                    if ($kosong) {
                        $this->errors[$field][] = $nama . ' wajib diisi.';
                        break;
                    }
                    continue;
                }

                if ($kosong) {
                    continue; // field opsional yang kosong tidak dicek lebih lanjut
                }

                $pesan = match ($kode) {
                    'email' => filter_var($nilai, FILTER_VALIDATE_EMAIL) ? null : $nama . ' tidak valid.',
                    'min' => mb_strlen((string) $nilai) >= (int) $arg ? null : $nama . ' minimal ' . $arg . ' karakter.',
                    'max' => mb_strlen((string) $nilai) <= (int) $arg ? null : $nama . ' maksimal ' . $arg . ' karakter.',
                    'numeric' => is_numeric($nilai) ? null : $nama . ' harus berupa angka.',
                    'integer' => filter_var($nilai, FILTER_VALIDATE_INT) !== false ? null : $nama . ' harus bilangan bulat.',
                    'positive' => (is_numeric($nilai) && (float) $nilai > 0) ? null : $nama . ' harus lebih dari 0.',
                    'in' => in_array((string) $nilai, explode(',', (string) $arg), true) ? null : $nama . ' tidak valid.',
                    'date' => self::tanggalValid((string) $nilai) ? null : $nama . ' bukan tanggal yang valid.',
                    'time' => preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', (string) $nilai) ? null : $nama . ' bukan jam yang valid.',
                    default => throw new \InvalidArgumentException('Aturan validasi tidak dikenal: ' . $kode),
                };

                if ($pesan !== null) {
                    $this->errors[$field][] = $pesan;
                    break;
                }
            }
        }
    }

    private static function tanggalValid(string $nilai): bool
    {
        $tanggal = \DateTime::createFromFormat('Y-m-d', $nilai);

        return $tanggal !== false && $tanggal->format('Y-m-d') === $nilai;
    }
}
