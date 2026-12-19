create database if not exists spotify;
use spotify;

-- các bảng:

-- nguoi_dung 
create table if not exists nguoi_dung (
    id int auto_increment primary key,
    ten_dang_nhap varchar(50) not null,
    mat_khau varchar(50) not null,
    email varchar(100) not null,
    so_dien_thoai varchar(10) not null
);

-- ca_si 
create table if not exists ca_si (
    id int auto_increment primary key,
    ten_ca_si varchar(100) not null
);

-- album
create table if not exists album (
    id int auto_increment primary key,
    ten_album varchar(100) not null,
    ngay_phat_hanh date not null
);

-- the_loai 
create table if not exists the_loai (
    id int auto_increment primary key,
    ten_the_loai varchar(100) not null
);

-- bai_hat 
create table if not exists bai_hat (
    id int auto_increment primary key,
    ten_bai_hat varchar(150) not null,
    ca_si_id int not null,
    album_id int not null,
    the_loai_id int not null,
    thoi_luong int not null,
    ngay_phat_hanh date not null,

    FOREIGN KEY (ca_si_id) REFERENCES ca_si(id),
    FOREIGN KEY (album_id) REFERENCES album(id),
    FOREIGN KEY (the_loai_id) REFERENCES the_loai(id)
);

-- yeu_thich 
create table if not exists yeu_thich (
    id int auto_increment primary key,
    nguoi_dung_id int not null,
    bai_hat_id int not null,
    ngay_them datetime default current_timestamp,

    unique (nguoi_dung_id, bai_hat_id),

    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id),
    FOREIGN KEY (bai_hat_id) REFERENCES bai_hat(id)
);

-- playlist 
create table if not exists playlist (
    id int auto_increment primary key,
    nguoi_dung_id int not null,
    ten_playlist varchar(150) not null,
    mo_ta text,
    ngay_tao datetime default current_timestamp,

    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id)
);

-- playlist_bai_hat 
create table if not exists playlist_bai_hat (
    id int auto_increment primary key,
    playlist_id int not null,
    bai_hat_id int not null,
    ngay_them datetime default current_timestamp,
    UNIQUE (playlist_id, bai_hat_id),

    FOREIGN KEY (playlist_id) REFERENCES playlist(id)
        ON DELETE CASCADE,

    FOREIGN KEY (bai_hat_id) REFERENCES bai_hat(id)
    -- không thêm thu_tu vì có id rồi 
);

-- truyền dữ liệu vào bảng 

-- nguoi_dung 
INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`)
VALUES ('tunglee278','tungdeptrai','tungle278@gmail.com','0984201277');

INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`)
VALUES ('admin','123','admin1@gmail.com','0863747659');

INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`)
VALUES ('tungleon','tungleondeptrai','tungleon@gmail.com','0984201999');

-- ca_si
INSERT INTO `ca_si`(`ten_ca_si`) VALUES ('Vũ.');
INSERT INTO `ca_si`(`ten_ca_si`) VALUES ('Hoàng Dũng');
INSERT INTO `ca_si`(`ten_ca_si`) VALUES ('Madihu');
INSERT INTO `ca_si`(`ten_ca_si`) VALUES ('Chillies');
INSERT INTO `ca_si`(`ten_ca_si`) VALUES ('Thái Đinh');

-- the_loai
INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('Indie');
INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('Ballad');
INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('Rap');
INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('Jazz');
INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('Pop');

-- album
INSERT INTO `album`(`ten_album`, `ngay_phat_hanh`) VALUES ('Hành Tinh Song Song','2019-11-06');
INSERT INTO `album`(`ten_album`, `ngay_phat_hanh`) VALUES ('Bảo tàng của nuối tiếc','2024-12-12');
INSERT INTO `album`(`ten_album`, `ngay_phat_hanh`) VALUES ('Xoay Tròn','2025-08-20');
INSERT INTO `album`(`ten_album`, `ngay_phat_hanh`) VALUES ('Yên','2020-09-01');
INSERT INTO `album`(`ten_album`, `ngay_phat_hanh`) VALUES ('Trên những đám mây','2023-06-28');
INSERT INTO `album`(`ten_album`, `ngay_phat_hanh`) VALUES ('Hoa Hồng','2021-03-16');

-- bai_hat 
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Phút ban đầu','1','1','1','300','2019-11-08');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Sâm panh','2','2','3','180','2022-12-03');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Lạ lùng','1','1','4','190','2016-10-05');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('If','4','3','5','200','2015-07-08');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Ngu nghếch','2','2','3','150','2018-05-02');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Đoạn kết mới','3','4','2','220','2024-01-02');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Là','1','1','1','100','2012-09-01');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Phố không em','2','3','5','310','2026-12-07');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Em','3','2','4','300','2011-11-01');
INSERT INTO `bai_hat`(`ten_bai_hat`, `ca_si_id`, `album_id`, `the_loai_id`, `thoi_luong`, `ngay_phat_hanh`) VALUES ('Secrect','4','3','2','400','2012-12-22');

-- yeu_thich
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(1, 1);
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(3, 4);
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(2, 3);
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(2, 4);
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(3, 6);
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(1, 8);
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(3, 5);
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(1, 9);
INSERT INTO `yeu_thich`(`nguoi_dung_id`, `bai_hat_id`)VALUES(2, 10);

-- playlist
INSERT INTO `playlist`(`nguoi_dung_id`, `ten_playlist`, `mo_ta`) VALUES ('1','Nhạc đi ngủ','ngủ thì nghe');
INSERT INTO `playlist`(`nguoi_dung_id`, `ten_playlist`, `mo_ta`) VALUES ('3','Tập gym','nghe lúc tập');
INSERT INTO `playlist`(`nguoi_dung_id`, `ten_playlist`, `mo_ta`) VALUES ('2','Nhạc chill','chill');

-- playlist_bai_hat
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('1','2');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('1','4');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('1','7');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('1','9');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('2','10');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('2','8');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('2','5');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('2','6');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('3','7');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('3','3');
INSERT INTO `playlist_bai_hat`(`playlist_id`, `bai_hat_id`) VALUES ('3','1');









