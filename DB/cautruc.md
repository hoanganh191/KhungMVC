CREATE DATABASE IF NOT EXISTS Ktra;
USE Ktra;

CREATE TABLE Nhacungcap (
    mancc INT PRIMARY KEY AUTO_INCREMENT,
    tenncc VARCHAR(100) NOT NULL,
    diachi VARCHAR(255),
    dienthoai VARCHAR(20)
);

CREATE TABLE Sanpham (
    masp INT PRIMARY KEY AUTO_INCREMENT,
    tensp VARCHAR(100) NOT NULL,
    gia INT,
    soluong INT,
    mancc INT,
    FOREIGN KEY (mancc) REFERENCES Nhacungcap(mancc)
);