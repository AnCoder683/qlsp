CREATE TABLE sanpham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(255) NOT NULL,
    loai VARCHAR(100),
    mota TEXT,

    donvitinh VARCHAR(50),

    soluongtonbandau INT DEFAULT 0,
    soluongtonhientai INT DEFAULT 0,

    giavon DECIMAL(12,2) DEFAULT 0,
    tileloinhuan DECIMAL(5,2) DEFAULT 0,
    giaban DECIMAL(12,2),

    hinhanh VARCHAR(500),

    trangthai BOOLEAN DEFAULT 1,

    nhacungcap VARCHAR(255),
    vitriluu VARCHAR(100),

    ngaytao DATETIME DEFAULT CURRENT_TIMESTAMP,
    ngaycapnhat DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;




INSERT INTO sanpham 
(ten, loai, mota, donvitinh, soluongtonbandau, soluongtonhientai, giavon, tileloinhuan, giaban, trangthai, nhacungcap, vitriluu)
VALUES
('Bút bi xanh', 'Văn phòng phẩm', 'Bút bi mực xanh', 'cái', 100, 100, 2000, 30.00, 2600, 1, 'Thiên Long', 'Kệ A1'),

('Bút bi đỏ', 'Văn phòng phẩm', 'Bút bi mực đỏ', 'cái', 100, 100, 2000, 30.00, 2600, 1, 'Thiên Long', 'Kệ A1'),

('Bút chì', 'Văn phòng phẩm', 'Bút chì viết và vẽ', 'cái', 100, 100, 1500, 30.00, 1950, 1, 'Thiên Long', 'Kệ A1'),

('Bút lông', 'Văn phòng phẩm', 'Bút lông viết bảng', 'cái', 100, 100, 5000, 30.00, 6500, 1, 'Thiên Long', 'Kệ A2'),

('Gôm tẩy', 'Văn phòng phẩm', 'Gôm tẩy bút chì', 'cái', 100, 100, 1000, 30.00, 1300, 1, 'Thiên Long', 'Kệ A2'),

('Thước kẻ', 'Văn phòng phẩm', 'Thước kẻ 20cm', 'cái', 100, 100, 3000, 30.00, 3900, 1, 'Thiên Long', 'Kệ A3'),

('Vở học sinh', 'Văn phòng phẩm', 'Vở 200 trang', 'cuốn', 100, 100, 8000, 30.00, 10400, 1, 'Hồng Hà', 'Kệ B1');