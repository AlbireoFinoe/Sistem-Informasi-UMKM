CREATE DATABASE umkm_semarang;
USE umkm_semarang;

CREATE TABLE umkm (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    pemilik VARCHAR(100),
    kategori VARCHAR(50),
    alamat TEXT,
    latitude DOUBLE,
    longitude DOUBLE,
    kontak VARCHAR(50)
);
