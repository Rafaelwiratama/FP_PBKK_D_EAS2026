<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKomikverseTables extends Migration
{
    public function up()
    {
        // 1. users
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'ENUM', 'constraint' => ['admin', 'petugas', 'anggota'], 'default' => 'anggota'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');

        // 2. genres
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_genre' => ['type' => 'VARCHAR', 'constraint' => 60, 'unique' => true],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            'deskripsi'  => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('genres');

        // 3. komik
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode_komik'    => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'judul'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'penulis'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'penerbit'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'tahun_terbit'  => ['type' => 'YEAR'],
            'volume'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'genre_id'      => ['type' => 'INT', 'unsigned' => true],
            'stok_total'    => ['type' => 'INT', 'default' => 1],
            'stok_tersedia' => ['type' => 'INT', 'default' => 1],
            'rak_lokasi'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'sinopsis'      => ['type' => 'TEXT', 'null' => true],
            'cover'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_hot'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('genre_id', 'genres', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('komik');

        // 4. anggota
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'kode_anggota'   => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama_lengkap'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'no_hp'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'alamat'         => ['type' => 'TEXT'],
            'tanggal_daftar' => ['type' => 'DATE'],
            'status'         => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('anggota');

        // 5. peminjaman
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode_pinjam'         => ['type' => 'VARCHAR', 'constraint' => 25, 'unique' => true],
            'anggota_id'          => ['type' => 'INT', 'unsigned' => true],
            'petugas_id'          => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'tanggal_pinjam'      => ['type' => 'DATE'],
            'tanggal_jatuh_tempo' => ['type' => 'DATE'],
            'tanggal_kembali'     => ['type' => 'DATE', 'null' => true],
            'status'              => ['type' => 'ENUM', 'constraint' => ['menunggu', 'dipinjam', 'dikembalikan', 'terlambat', 'ditolak'], 'default' => 'menunggu'],
            'total_denda'         => ['type' => 'INT', 'default' => 0],
            'catatan'             => ['type' => 'TEXT', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('anggota_id', 'anggota', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('petugas_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('peminjaman');

        // 6. detail_peminjaman
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'peminjaman_id'   => ['type' => 'INT', 'unsigned' => true],
            'komik_id'        => ['type' => 'INT', 'unsigned' => true],
            'jumlah'          => ['type' => 'INT', 'default' => 1],
            'kondisi_kembali' => ['type' => 'ENUM', 'constraint' => ['baik', 'rusak', 'hilang'], 'default' => 'baik'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('peminjaman_id', 'peminjaman', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('komik_id', 'komik', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('detail_peminjaman');
    }

    public function down()
    {
        $this->forge->dropTable('detail_peminjaman', true);
        $this->forge->dropTable('peminjaman', true);
        $this->forge->dropTable('anggota', true);
        $this->forge->dropTable('komik', true);
        $this->forge->dropTable('genres', true);
        $this->forge->dropTable('users', true);
    }
}
