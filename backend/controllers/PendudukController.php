<?php
/**
 * PendudukController - CRUD Data Kependudukan (Admin Only)
 * SIPESPEK - Desa Wangkar Weli
 */

class PendudukController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * GET /penduduk
     * List semua penduduk dengan pagination & search
     */
    public function index(): void {
        AuthMiddleware::requireRole(['admin', 'kades']);

        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $perPage  = min(100, max(1, (int) ($_GET['per_page'] ?? 10)));
        $search   = sanitize($_GET['search'] ?? '');
        $offset   = ($page - 1) * $perPage;

        $where = '';
        $params = [];

        if (!empty($search)) {
            $where = 'WHERE nik LIKE ? OR nama LIKE ? OR no_kk LIKE ?';
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }

        // Count total
        $stmtCount = $this->db->prepare("SELECT COUNT(*) FROM penduduk {$where}");
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetchColumn();

        // Fetch data
        $stmt = $this->db->prepare("SELECT * FROM penduduk {$where} ORDER BY nama ASC LIMIT {$perPage} OFFSET {$offset}");
        $stmt->execute($params);
        $data = $stmt->fetchAll();

        sendSuccess('Data penduduk berhasil dimuat.', [
            'data'       => $data,
            'pagination' => [
                'total'    => $total,
                'page'     => $page,
                'per_page' => $perPage,
                'pages'    => (int) ceil($total / $perPage),
            ]
        ]);
    }

    /**
     * GET /penduduk/{id}
     * Detail satu penduduk
     */
    public function show(int $id): void {
        AuthMiddleware::requireRole(['admin', 'kades']);

        $stmt = $this->db->prepare('SELECT * FROM penduduk WHERE id = ?');
        $stmt->execute([$id]);
        $penduduk = $stmt->fetch();

        if (!$penduduk) {
            sendNotFound('Data penduduk tidak ditemukan.');
        }

        sendSuccess('Data penduduk berhasil dimuat.', $penduduk);
    }

    /**
     * POST /penduduk
     * Tambah data penduduk baru
     */
    public function store(): void {
        AuthMiddleware::requireRole('admin');

        $data = $this->validatePayload(getJsonBody());

        if ($data['nik'] !== null) {
            $stmt = $this->db->prepare('SELECT id FROM penduduk WHERE nik = ?');
            $stmt->execute([$data['nik']]);
            if ($stmt->fetch()) {
                sendError('NIK sudah terdaftar dalam data penduduk.', null, 409);
            }
        }

        $stmt = $this->db->prepare(
            'INSERT INTO penduduk
                (nik, no_kk, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, rt_rw, dusun, agama, status_perkawinan, pekerjaan, no_hp, pendidikan, jenis_bantuan, keterangan)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $data['nik'],
            $data['no_kk'],
            $data['nama'],
            $data['tempat_lahir'],
            $data['tanggal_lahir'],
            $data['jenis_kelamin'],
            $data['alamat'],
            $data['rt_rw'],
            $data['dusun'],
            $data['agama'],
            $data['status_perkawinan'],
            $data['pekerjaan'],
            $data['no_hp'],
            $data['pendidikan'],
            $data['jenis_bantuan'],
            $data['keterangan'],
        ]);

        $id = $this->db->lastInsertId();
        sendSuccess('Data penduduk berhasil ditambahkan.', ['id' => (int) $id], 201);
    }

    /**
     * PUT /penduduk/{id}
     * Update data penduduk
     */
    public function update(int $id): void {
        AuthMiddleware::requireRole('admin');

        $stmt = $this->db->prepare('SELECT id FROM penduduk WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            sendNotFound('Data penduduk tidak ditemukan.');
        }

        $data = $this->validatePayload(getJsonBody());

        // Cek NIK duplikat (exclude diri sendiri), hanya jika NIK diisi.
        if ($data['nik'] !== null) {
            $stmt = $this->db->prepare('SELECT id FROM penduduk WHERE nik = ? AND id != ?');
            $stmt->execute([$data['nik'], $id]);
            if ($stmt->fetch()) {
                sendError('NIK sudah digunakan oleh penduduk lain.', null, 409);
            }
        }

        $stmt = $this->db->prepare(
            'UPDATE penduduk SET
                nik=?, no_kk=?, nama=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?,
                alamat=?, rt_rw=?, dusun=?, agama=?, status_perkawinan=?, pekerjaan=?,
                no_hp=?, pendidikan=?, jenis_bantuan=?, keterangan=?
             WHERE id=?'
        );

        $stmt->execute([
            $data['nik'],
            $data['no_kk'],
            $data['nama'],
            $data['tempat_lahir'],
            $data['tanggal_lahir'],
            $data['jenis_kelamin'],
            $data['alamat'],
            $data['rt_rw'],
            $data['dusun'],
            $data['agama'],
            $data['status_perkawinan'],
            $data['pekerjaan'],
            $data['no_hp'],
            $data['pendidikan'],
            $data['jenis_bantuan'],
            $data['keterangan'],
            $id,
        ]);

        sendSuccess('Data penduduk berhasil diperbarui.');
    }

    /**
     * Validasi payload tambah/edit penduduk.
     * Hanya nama yang wajib; NIK/KK/tanggal lahir boleh kosong karena data
     * sumber memang banyak yang belum lengkap.
     */
    private function validatePayload(array $body): array {
        $nama = $this->nullableString($body['nama'] ?? null, 100);
        if ($nama === null) {
            sendError("Field 'nama' wajib diisi.");
        }

        $nik = $this->nullableString($body['nik'] ?? null, 16);
        if ($nik !== null && !preg_match('/^\d{16}$/', $nik)) {
            sendError('NIK harus 16 digit angka.');
        }

        $noKk = $this->nullableString($body['no_kk'] ?? null, 16);
        if ($noKk !== null && !preg_match('/^\d{16}$/', $noKk)) {
            sendError('No. KK harus 16 digit angka.');
        }

        $tempatLahir = $this->nullableString($body['tempat_lahir'] ?? null, 50);

        $tanggalLahir = $this->nullableString($body['tanggal_lahir'] ?? null, 10);
        if ($tanggalLahir !== null) {
            $date = DateTime::createFromFormat('!Y-m-d', $tanggalLahir);
            if (!$date || $date->format('Y-m-d') !== $tanggalLahir) {
                sendError('Format tanggal lahir tidak valid.');
            }
            if ($date > new DateTime('today')) {
                sendError('Tanggal lahir tidak boleh di masa depan.');
            }
        }

        $jenisKelamin = $this->nullableString($body['jenis_kelamin'] ?? null, 1);
        if ($jenisKelamin !== null && !in_array($jenisKelamin, ['L', 'P'], true)) {
            sendError('Jenis kelamin harus L atau P.');
        }

        return [
            'nik'               => $nik,
            'no_kk'             => $noKk,
            'nama'              => $nama,
            'tempat_lahir'      => $tempatLahir,
            'tanggal_lahir'     => $tanggalLahir,
            'jenis_kelamin'     => $jenisKelamin,
            'alamat'            => $this->nullableString($body['alamat'] ?? null, 500) ?? 'Dusun Weli, Desa Wangkar Weli',
            'rt_rw'             => $this->nullableString($body['rt_rw'] ?? null, 10),
            'dusun'             => $this->nullableString($body['dusun'] ?? null, 50) ?? 'Weli',
            'agama'             => $this->nullableString($body['agama'] ?? null, 20),
            'status_perkawinan' => $this->nullableString($body['status_perkawinan'] ?? null, 20),
            'pekerjaan'         => $this->nullableString($body['pekerjaan'] ?? null, 50),
            'no_hp'             => $this->nullableString($body['no_hp'] ?? null, 15),
            'pendidikan'        => $this->nullableString($body['pendidikan'] ?? null, 50),
            'jenis_bantuan'     => $this->nullableString($body['jenis_bantuan'] ?? null, 100),
            'keterangan'        => $this->nullableString($body['keterangan'] ?? null, 1000),
        ];
    }

    private function nullableString($value, int $maxLength): ?string {
        if ($value === null || $value === false || !is_scalar($value)) {
            return null;
        }

        $text = trim((string) $value);
        if ($text === '') {
            return null;
        }

        $text = sanitize($text);
        $length = function_exists('mb_strlen') ? mb_strlen($text) : strlen($text);
        if ($length > $maxLength) {
            $text = function_exists('mb_substr')
                ? mb_substr($text, 0, $maxLength)
                : substr($text, 0, $maxLength);
        }

        return $text;
    }

    /**
     * DELETE /penduduk/{id}
     * Hapus data penduduk
     */
    public function destroy(int $id): void {
        AuthMiddleware::requireRole('admin');

        $stmt = $this->db->prepare('SELECT id FROM penduduk WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            sendNotFound('Data penduduk tidak ditemukan.');
        }

        $stmt = $this->db->prepare('DELETE FROM penduduk WHERE id = ?');
        $stmt->execute([$id]);

        sendSuccess('Data penduduk berhasil dihapus.');
    }
}
