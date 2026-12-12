<?php

declare(strict_types=1);

namespace App\Models;

use mysqli;
use RuntimeException;

class User
{
    private mysqli $koneksi;
    private string $namaTabel = 'user';

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function getAll(): array
    {
        $sql = "SELECT iduser, namauser, username, role, alamat, nohp, foto
                FROM {$this->namaTabel}
                ORDER BY iduser DESC";

        $result = $this->koneksi->query($sql);

        if (!$result) {
            throw new RuntimeException($this->koneksi->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->koneksi->prepare(
            "SELECT iduser, namauser, username, role, alamat, nohp, foto
             FROM {$this->namaTabel}
             WHERE iduser = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    public function getByUsername(string $username): ?array
    {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM {$this->namaTabel}
             WHERE username = ?
             LIMIT 1"
        );

        $stmt->bind_param('s', $username);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    public function create(
        string $namauser,
        string $username,
        string $password,
        string $role,
        string $alamat,
        string $nohp = '',
        string $foto = ''
    ): bool {
        if (!in_array($role, ['admin', 'petugas'], true)) {
            return false;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->koneksi->prepare(
            "INSERT INTO {$this->namaTabel}
            (namauser, username, password, role, alamat, nohp, foto)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            'sssssss',
            $namauser,
            $username,
            $passwordHash,
            $role,
            $alamat,
            $nohp,
            $foto
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function update(
        int $id,
        string $namauser,
        string $username,
        string $role,
        string $alamat,
        string $nohp = '',
        string $foto = ''
    ): bool {
        if (!in_array($role, ['admin', 'petugas'], true)) {
            return false;
        }

        $stmt = $this->koneksi->prepare(
            "UPDATE {$this->namaTabel}
             SET namauser = ?,
                 username = ?,
                 role = ?,
                 alamat = ?,
                 nohp = ?,
                 foto = ?
             WHERE iduser = ?"
        );

        $stmt->bind_param(
            'ssssssi',
            $namauser,
            $username,
            $role,
            $alamat,
            $nohp,
            $foto,
            $id
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function updatePassword(int $id, string $password): bool
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->koneksi->prepare(
            "UPDATE {$this->namaTabel}
             SET password = ?
             WHERE iduser = ?"
        );

        $stmt->bind_param('si', $passwordHash, $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function verifyLogin(
        string $username,
        string $password
    ): ?array {
        $user = $this->getByUsername($username);

        if (!$user) {
            return null;
        }

        $passwordDatabase = (string) $user['password'];

        // Memeriksa password yang sudah menggunakan hash.
        if (password_verify($password, $passwordDatabase)) {

            // Memperbarui hash jika diperlukan.
            if (password_needs_rehash($passwordDatabase, PASSWORD_DEFAULT)) {
                if (!$this->updatePassword(
                    (int) $user['iduser'],
                    $password
                )) {
                    return null;
                }
            }

        } else {
            // Memeriksa password lama yang masih berupa teks biasa.
            if (!hash_equals($passwordDatabase, $password)) {
                return null;
            }

            // Mengubah password lama menjadi hash.
            if (!$this->updatePassword(
                (int) $user['iduser'],
                $password
            )) {
                return null;
            }
        }

        unset($user['password']);

        return $user;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->koneksi->prepare(
            "DELETE FROM {$this->namaTabel}
             WHERE iduser = ?"
        );

        $stmt->bind_param('i', $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function usernameExists(
        string $username,
        ?int $exceptId = null
    ): bool {
        if ($exceptId !== null) {
            $stmt = $this->koneksi->prepare(
                "SELECT iduser
                 FROM {$this->namaTabel}
                 WHERE username = ?
                 AND iduser != ?
                 LIMIT 1"
            );

            $stmt->bind_param('si', $username, $exceptId);
        } else {
            $stmt = $this->koneksi->prepare(
                "SELECT iduser
                 FROM {$this->namaTabel}
                 WHERE username = ?
                 LIMIT 1"
            );

            $stmt->bind_param('s', $username);
        }

        $stmt->execute();

        $ada = $stmt->get_result()->num_rows > 0;

        $stmt->close();

        return $ada;
    }
}
