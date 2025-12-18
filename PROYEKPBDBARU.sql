
SET FOREIGN_KEY_CHECKS = 0;

-- Drop semua tabel dari bawah ke atas
DROP TABLE IF EXISTS detail_retur;
DROP TABLE IF EXISTS retur;
DROP TABLE IF EXISTS detail_penjualan;
DROP TABLE IF EXISTS penjualan;
DROP TABLE IF EXISTS kartu_stok;
DROP TABLE IF EXISTS detail_penerimaan;
DROP TABLE IF EXISTS penerimaan;
DROP TABLE IF EXISTS detail_pengadaan;
DROP TABLE IF EXISTS pengadaan;
DROP TABLE IF EXISTS margin_penjualan;
DROP TABLE IF EXISTS vendor;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS satuan;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS role;

-- Aktifkan kembali foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- =========================
-- 1. ROLE
-- =========================
CREATE TABLE role (
    idrole INT PRIMARY KEY AUTO_INCREMENT,
    nama_role VARCHAR(100) NOT NULL
);

-- =========================
-- 2. USER
-- =========================
CREATE TABLE user (
    iduser INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(45) NOT NULL,
    password VARCHAR(100) NOT NULL,
    idrole INT NOT NULL,
    CONSTRAINT fk_user_role FOREIGN KEY (idrole) REFERENCES role(idrole)
);

-- =========================
-- 3. SATUAN
-- =========================
CREATE TABLE satuan (
    idsatuan INT PRIMARY KEY AUTO_INCREMENT,
    nama_satuan VARCHAR(45) NOT NULL,
    status TINYINT NOT NULL
);

-- =========================
-- 4. BARANG
-- =========================
CREATE TABLE barang (
    idbarang INT PRIMARY KEY AUTO_INCREMENT,
    jenis CHAR(1) NOT NULL,
    nama VARCHAR(45) NOT NULL,
    idsatuan INT NOT NULL,
    status TINYINT NOT NULL,
    harga INT NOT NULL,
    CONSTRAINT fk_barang_satuan FOREIGN KEY (idsatuan) REFERENCES satuan(idsatuan)
);

-- =========================
-- 5. VENDOR
-- =========================
CREATE TABLE vendor (
    idvendor INT PRIMARY KEY AUTO_INCREMENT,
    nama_vendor VARCHAR(100) NOT NULL,
    badan_hukum CHAR(1) NOT NULL,
    status CHAR(1) NOT NULL
);

-- =========================
-- 6. MARGIN PENJUALAN
-- =========================
CREATE TABLE margin_penjualan (
    idmargin_penjualan INT PRIMARY KEY AUTO_INCREMENT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    persen DOUBLE NOT NULL,
    status TINYINT NOT NULL,
    iduser INT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT fk_margin_user FOREIGN KEY (iduser) REFERENCES user(iduser)
);

-- =========================
-- 7. PENGADAAN
-- =========================
CREATE TABLE pengadaan (
    idpengadaan INT PRIMARY KEY AUTO_INCREMENT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    user_iduser INT NOT NULL,
    status CHAR(1) NOT NULL,
    vendor_idvendor INT NOT NULL,
    subtotal_nilai INT NOT NULL,
    ppn INT NOT NULL,
    total_nilai INT NOT NULL,
    CONSTRAINT fk_pengadaan_user FOREIGN KEY (user_iduser) REFERENCES user(iduser),
    CONSTRAINT fk_pengadaan_vendor FOREIGN KEY (vendor_idvendor) REFERENCES vendor(idvendor)
);

-- =========================
-- 8. DETAIL PENGADAAN
-- =========================
CREATE TABLE detail_pengadaan (
    iddetail_pengadaan INT PRIMARY KEY AUTO_INCREMENT,
    harga_satuan INT NOT NULL,
    jumlah INT NOT NULL,
    sub_total INT NOT NULL,
    idpengadaan INT NOT NULL,
    idbarang INT NOT NULL,
    CONSTRAINT fk_detailpengadaan_pengadaan FOREIGN KEY (idpengadaan) REFERENCES pengadaan(idpengadaan),
    CONSTRAINT fk_detailpengadaan_barang FOREIGN KEY (idbarang) REFERENCES barang(idbarang)
);

-- =========================
-- 9. PENERIMAAN
-- =========================
CREATE TABLE penerimaan (
    idpenerimaan INT PRIMARY KEY AUTO_INCREMENT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    status CHAR(1) NOT NULL,
    idpengadaan INT NOT NULL,
    iduser INT NOT NULL,
    CONSTRAINT fk_penerimaan_pengadaan FOREIGN KEY (idpengadaan) REFERENCES pengadaan(idpengadaan),
    CONSTRAINT fk_penerimaan_user FOREIGN KEY (iduser) REFERENCES user(iduser)
);

-- =========================
-- 10. DETAIL PENERIMAAN
-- =========================
CREATE TABLE detail_penerimaan (
    iddetail_penerimaan INT PRIMARY KEY AUTO_INCREMENT,
    idpenerimaan INT NOT NULL,
    barang_idbarang INT NOT NULL,
    jumlah_terima INT NOT NULL,
    harga_satuan_terima INT NOT NULL,
    sub_total_terima INT NOT NULL,
    CONSTRAINT fk_detailpenerimaan_penerimaan FOREIGN KEY (idpenerimaan) REFERENCES penerimaan(idpenerimaan),
    CONSTRAINT fk_detailpenerimaan_barang FOREIGN KEY (barang_idbarang) REFERENCES barang(idbarang)
);

-- =========================
-- 11. KARTU STOK
-- =========================
CREATE TABLE kartu_stok (
    idkartu_stok INT PRIMARY KEY AUTO_INCREMENT,
    jenis_transaksi CHAR(1) NOT NULL,
    masuk INT NOT NULL,
    keluar INT NOT NULL,
    stok INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    idtransaksi INT NOT NULL,
    idbarang INT NOT NULL,
    CONSTRAINT fk_kartustok_barang FOREIGN KEY (idbarang) REFERENCES barang(idbarang)
);

-- =========================
-- 12. PENJUALAN
-- =========================
CREATE TABLE penjualan (
    idpenjualan INT PRIMARY KEY AUTO_INCREMENT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    subtotal_nilai INT NOT NULL,
    ppn INT NOT NULL,
    total_nilai INT NOT NULL,
    iduser INT NOT NULL,
    idmargin_penjualan INT NOT NULL,
    CONSTRAINT fk_penjualan_user FOREIGN KEY (iduser) REFERENCES user(iduser),
    CONSTRAINT fk_penjualan_margin FOREIGN KEY (idmargin_penjualan) REFERENCES margin_penjualan(idmargin_penjualan)
);

-- =========================
-- 13. DETAIL PENJUALAN
-- =========================
CREATE TABLE detail_penjualan (
    iddetail_penjualan INT PRIMARY KEY AUTO_INCREMENT,
    harga_satuan INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    penjualan_idpenjualan INT NOT NULL,
    idbarang INT NOT NULL,
    CONSTRAINT fk_detailpenjualan_penjualan FOREIGN KEY (penjualan_idpenjualan) REFERENCES penjualan(idpenjualan),
    CONSTRAINT fk_detailpenjualan_barang FOREIGN KEY (idbarang) REFERENCES barang(idbarang)
);

-- =========================
-- 14. RETUR
-- =========================
CREATE TABLE retur (
    idretur INT PRIMARY KEY AUTO_INCREMENT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    idpenerimaan INT NOT NULL,
    iduser INT NOT NULL,
    CONSTRAINT fk_retur_penerimaan FOREIGN KEY (idpenerimaan) REFERENCES penerimaan(idpenerimaan),
    CONSTRAINT fk_retur_user FOREIGN KEY (iduser) REFERENCES user(iduser)
);

-- =========================
-- 15. DETAIL RETUR
-- =========================
CREATE TABLE detail_retur (
    iddetail_retur INT PRIMARY KEY AUTO_INCREMENT,
    jumlah INT NOT NULL,
    alasan VARCHAR(200) NOT NULL,
    idretur INT NOT NULL,
    iddetail_penerimaan INT NOT NULL,
    CONSTRAINT fk_detailretur_retur FOREIGN KEY (idretur) REFERENCES retur(idretur),
    CONSTRAINT fk_detailretur_detailpenerimaan FOREIGN KEY (iddetail_penerimaan) REFERENCES detail_penerimaan(iddetail_penerimaan)
);

-- =======================================
-- INSERT DATA
-- =======================================

-- 1. ROLE
INSERT INTO role (nama_role) VALUES
('Super Admin'),
('Admin Penjualan');

-- 2. USER
INSERT INTO user (username, password, idrole) VALUES
('superadmin', 'super123', 1),
('adminpenjualan', 'admin123', 2);

-- 3. SATUAN
INSERT INTO satuan (nama_satuan, status) VALUES
('Pcs', 1),
('Box', 1),
('Kg', 1),
('Liter', 1),
('Pack', 1);

-- 4. BARANG
INSERT INTO barang (jenis, nama, idsatuan, status, harga) VALUES
('A', 'Indomie Goreng', 1, 1, 3000),
('A', 'Aqua 600ml', 4, 1, 5000),
('B', 'Beras 5kg', 3, 1, 60000),
('A', 'Susu Kotak', 4, 1, 12000),
('B', 'Rokok Marlboro', 1, 1, 25000);

-- 5. VENDOR
INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES
('PT Sumber Makmur', 'P', '1'),
('CV Sejahtera Abadi', 'C', '1'),
('UD Sentosa Jaya', 'U', '1'),
('PT Indofood', 'P', '1'),
('PT Aqua Group', 'P', '1');

-- 6. MARGIN PENJUALAN
INSERT INTO margin_penjualan (persen, status, iduser) VALUES
(5.0, 1, 1),
(10.0, 1, 2),
(6.0, 1, 2);

SELECT * FROM vendor;