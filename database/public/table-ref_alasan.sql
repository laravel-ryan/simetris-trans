-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               PostgreSQL 18.3 on x86_64-windows, compiled by msvc-19.44.35223, 64-bit
-- Server OS:                    
-- HeidiSQL Version:             12.17.0.7270
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES  */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table public.ref_alasan
CREATE TABLE IF NOT EXISTS "ref_alasan" (
	"rals_kode" VARCHAR(5) NOT NULL,
	"rals_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"rals_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rals_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rals_userupdate" BIGINT NULL DEFAULT NULL,
	"rals_rjtrans_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("rals_kode")
);

INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('00', 'Tambah Tagihan Kartu (Tanpa Cetak)', '1', now(), 1, '09');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('01', 'Kesalahan Entry', '1', now(), 1, '01');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('02', 'Atas Permintaan Pasien', '1', now(), 1, '01');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('03', 'Batal sistem', '1', now(), 1, '01');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('04', 'Atas Instruksi Dokter', '1', now(), 1, '02');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('05', 'Perubahan cara bayar', '1', now(), 1, '06');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('06', 'Disposisi MD', '1', now(), 1, '06');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('07', 'Cetak ulang kartu', '1', now(), 1, '09');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('08', 'Cetak kartu atas permintaan pasien', '1', now(), 1, '09');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('09', 'Label Kurang', '1', now(), 1, '10');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('10', 'Hasil Ekstrim', '1', now(), 1, '10');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('100', 'Kesalahan Produksi', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('101', 'Kesalahan Penyimpanan', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('102', 'Mislek', '1', now(), 1, '14');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('103', 'Lain-lain', '1', now(), 1, '04');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('104', 'Melebihi estimasi waktu bius terakhir', '1', now(), 1, '02');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('105', 'Diambil Keluarga', '1', now(), 41, '22');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('106', 'Pulang Paksa', '1', now(), 41, '22');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('107', 'Kremasi Massal', '1', now(), 41, '22');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('108', 'Kesalahan Entry', '1', now(), 1, '23');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('109', 'Kondisi Klinis Pasien', '1', now(), 1, '23');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('11', 'Sample kurang', '1', now(), 1, '10');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('110', 'Last Cut', '1', now(), 1, '23');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('111', 'Alasan Lain', '1', now(), 1, '23');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('112', 'Dilayani Farmasi', '1', now(), 1, '25');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('113', 'Dibatalkan Sistem tidak dilayani Farmasi', '1', now(), 1, '25');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('114', 'Atas Permintaan Pasien', '1', now(), 1, '24');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('115', 'DPJP Berhalangan hadir', '1', now(), 1, '24');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('116', 'Indikasi Klinis', '1', now(), 1, '24');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('12', 'Sample lisis', '1', now(), 1, '10');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('13', 'Homogenitas kurang', '1', now(), 1, '10');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('14', 'Keterlambatan pengiriman sample', '1', now(), 1, '10');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('15', 'Ikterik', '1', now(), 1, '10');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('16', 'Lipemik', '1', now(), 1, '10');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('17', 'Lain-lain', '1', NOW(), 1, NULL);
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('18', 'Indikasi Medis', '1', now(), 1, '03');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('19', 'Kesalahan Entry', '1', now(), 1, '02');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('20', 'Kesalahan Entry', '1', now(), 1, '03');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('21', 'Alat Rusak', '1', now(), 1, '02');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('22', 'Kesalahan Entry', '1', now(), 1, '11');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('23', 'Lain-lain', '1', now(), 1, '11');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('24', 'Alasan Lain', '1', now(), 1, '06');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('25', 'Kesalahan Entry', '1', now(), 1, '12');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('26', 'Disposisi MD', '1', now(), 1, '12');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('27', 'Hapus Data', '1', now(), 1, '12');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('28', 'Tensi Tinggi/Rendah', '1', now(), 1, '13');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('29', 'HB Tinggi/Rendah', '1', now(), 1, '13');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('30', 'Kurang Tidur/Istirahat', '1', now(), 1, '13');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('31', 'Minum Obat', '1', now(), 1, '13');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('32', 'Berat Badan Kurang', '1', now(), 1, '13');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('33', 'Beda Golongan Darah', '1', now(), 1, '13');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('34', 'Lain-lain', '1', now(), 1, '13');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('35', 'Pingsan', '1', now(), 1, '14');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('36', 'Mual', '1', now(), 1, '14');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('37', 'Muntah', '1', now(), 1, '14');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('38', 'Pusing', '1', now(), 1, '14');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('39', 'Kejang-kejang', '1', now(), 1, '14');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('40', 'Lain-lain', '1', now(), 1, '14');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('41', 'Perilaku Beresiko', '1', now(), 1, '13');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('42', 'Double SPKD', '1', now(), 1, '15');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('43', 'Lain-lain', '1', now(), 1, '15');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('44', 'REVISI FEEDBACK BPJS', '1', now(), 1, NULL);
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('45', 'Expired', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('46', 'Tidak lolos Skrining', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('47', 'Lisis', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('48', 'Kesalahan Entry', '1', now(), 1, '17');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('49', 'Perubahan cara bayar', '1', now(), 1, '17');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('50', 'Disposisi MD', '1', now(), 1, '17');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('51', 'Alasan Lain', '1', now(), 1, '17');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('52', 'Atas Instruksi Dokter', '1', now(), 1, '18');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('53', 'Disposisi MD', '1', now(), 1, '18');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('54', 'Kesalahan Entry', '1', now(), 1, '18');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('55', 'Keputusan DPJP', '1', now(), 1, '04');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('56', 'Penyelesaian Tindakan', '1', now(), 1, '04');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('57', 'Koding', '1', now(), 1, '04');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('58', 'Obat', '1', now(), 1, '04');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('59', 'Keluarga', '1', now(), 1, '04');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('60', 'Administrasi', '1', now(), 1, '04');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('61', 'Koding', '1', now(), 1, '19');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('62', 'Verifikasi Akhir', '1', now(), 1, '19');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('63', 'Jaminan', '1', now(), 1, '19');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('64', 'Input tindakan', '1', now(), 1, '19');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('65', 'Lain-lain', '1', now(), 1, '19');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('66', 'Meninggal', '1', now(), 1, '19');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('67', 'Lipemik', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('68', 'Multipara', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('69', 'Kantong Darah Rusak', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('70', 'Volume tidak Sesuai', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('71', 'Kontaminasi Sel Darah Merah', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('72', 'Sisa Pediatrik', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('73', 'Coombs Test Positif', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('74', 'Skrinning Antibodi Positif', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('75', 'Diskrepansi Golongan Darah', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('76', 'Kesalahan Produksi', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('77', 'Kesalahan Penyimpanan', '1', now(), 1, '16');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('78', 'Lisis', '1', now(), 1, '20');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('79', 'Lipemik', '1', now(), 1, '20');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('80', 'Multipara', '1', now(), 1, '20');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('81', 'Kantong Darah Rusak', '1', now(), 1, '20');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('82', 'Volume tidak Sesuai', '1', now(), 1, '20');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('83', 'Kontaminasi Sel Darah Merah', '1', now(), 1, '20');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('84', 'Kesalahan Produksi', '1', now(), 1, '20');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('85', 'Kesalahan Penyimpanan', '1', now(), 1, '20');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('86', 'Lisis', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('87', 'Lipemik', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('88', 'Multipara', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('89', 'Kantong Darah Rusak', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('90', 'Volume tidak Sesuai', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('91', 'Kontaminasi Sel Darah Merah', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('92', 'Coombs Test Positif', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('93', 'Skrining Antibodi Positif', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('94', 'Diskrepansi Golongan Darah', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('95', 'Reaktif IMLTD', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('96', 'Riwayat Reaktif IMLTD', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('97', 'Greyzone IMLTD', '1', now(), 1, '21');
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('98', 'Hapus Data', '1', NOW(), 1, NULL);
INSERT INTO "ref_alasan" ("rals_kode", "rals_nama", "rals_isaktif", "rals_lastupdate", "rals_userupdate", "rals_rjtrans_kode") VALUES ('99', 'Alasan lain', '1', NOW(), 1, NULL);


-- Dumping data for table public.ref_alasan: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
