-- Cơ sở dữ liệu Web Đặt Vé Xem Phim (DA1)
CREATE DATABASE IF NOT EXISTS `cinema_mvc` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cinema_mvc`;

-- 1. Bảng Thể loại (genres)
CREATE TABLE IF NOT EXISTS `genres` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng Rạp chiếu phim (cinemas)
CREATE TABLE IF NOT EXISTS `cinemas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `address` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng Phim (movies)
CREATE TABLE IF NOT EXISTS `movies` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `genre_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `director` VARCHAR(100) DEFAULT 'Đang cập nhật',
    `duration` INT NOT NULL COMMENT 'Thời lượng (phút)',
    `release_date` DATE NOT NULL,
    `poster` VARCHAR(500) NOT NULL,
    `description` TEXT,
    FOREIGN KEY (`genre_id`) REFERENCES `genres`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng Suất chiếu (showtimes)
CREATE TABLE IF NOT EXISTS `showtimes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `movie_id` INT NOT NULL,
    `cinema_id` INT NOT NULL,
    `room_name` VARCHAR(50) NOT NULL,
    `show_date` DATE NOT NULL,
    `show_time` TIME NOT NULL,
    `price` INT NOT NULL COMMENT 'Giá vé cơ bản (VNĐ)',
    FOREIGN KEY (`movie_id`) REFERENCES `movies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`cinema_id`) REFERENCES `cinemas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng Tài khoản người dùng (users)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `fullname` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `phone` VARCHAR(20) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng Đặt vé (bookings)
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_code` VARCHAR(30) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `showtime_id` INT NOT NULL,
    `seats` VARCHAR(255) NOT NULL COMMENT 'Danh sách ghế, VD: A1, A2',
    `total_price` INT NOT NULL,
    `payment_method` VARCHAR(50) NOT NULL COMMENT 'VNPay, MoMo, VietQR...',
    `payment_status` VARCHAR(50) DEFAULT 'Đã thanh toán',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`showtime_id`) REFERENCES `showtimes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- DỮ LIỆU MẪU (SEED DATA)
-- ==========================================

INSERT INTO `genres` (`id`, `name`) VALUES
(1, 'Hành Động'),
(2, 'Kinh Dị'),
(3, 'Tình Cảm'),
(4, 'Hoạt Hình'),
(5, 'Khoa Học Viễn Tưởng');

INSERT INTO `cinemas` (`id`, `name`, `address`) VALUES
(1, 'CGV Vincom Center Bà Triệu', 'Tầng 6, Vincom Center, 191 Bà Triệu, Hai Bà Trưng, Hà Nội'),
(2, 'Lotte Cinema West Lake', 'Tầng 4, Lotte Mall Tây Hồ, 272 Võ Chí Công, Hà Nội'),
(3, 'Galaxy Nguyễn Du', '116 Nguyễn Du, Quận 1, TP. Hồ Chí Minh'),
(4, 'BHD Star Bitexco', 'Tầng 3, Tháp Bitexco, 2 Hải Triều, Quận 1, TP. Hồ Chí Minh');

INSERT INTO `movies` (`id`, `genre_id`, `title`, `director`, `duration`, `release_date`, `poster`, `description`) VALUES
(1, 3, 'Chị Chị Em Em 3', 'Nguyễn Hữu Hoàng', 125, '2026-10-30', 'assets/movie_ccem3.jpg', 'Những bí mật gia tộc đầy toan tính và tham vọng trong giới thượng lưu được hé mở, cuốn các nhân vật vào vòng xoáy hận thù và phản bội nghẹt thở.'),
(2, 1, 'Trại Buôn Người', 'Toni Dương Bảo Anh & Mèo Bích Trang', 118, '2026-09-25', 'assets/movie_tbn.jpg', 'Hành trình đào tẩu sinh tử và cuộc đối đầu nghẹt thở chống lại đường dây tội phạm buôn người xuyên quốc gia để giành lại tự do và sự sống.'),
(3, 2, 'Án Mạng Karaoke', 'Hoàng Lê', 105, '2026-10-30', 'assets/movie_amk.jpg', 'Lời nguyền chết chóc bí ẩn từ phòng hát karaoke cổ quái và câu chuyện "Có một giọng hát đang chết" gieo rắc nỗi kinh hoàng tột cùng cho bất kỳ ai bước chân vào.'),
(4, 3, 'Bò Sữa Bay', 'Nguyễn Phạm Thành Đạt', 115, '2026-11-06', 'assets/movie_bsb.jpg', 'Tác phẩm điện ảnh cảm động và tươi sáng về tuổi trẻ, tình bạn và ước mơ bay cao của những người trẻ tại vùng thảo nguyên nông trại bò sữa.'),
(5, 5, 'Godzilla Trừ Không', 'Takashi Yamazaki', 125, '2026-11-06', 'assets/movie_godzilla.png', 'Một con quái vật nguyên thủy khổng lồ trỗi dậy từ đáy biển sâu, đe dọa biến Nhật Bản từ đống tro tàn chiến tranh trở về con số âm.'),
(6, 1, 'Hope Vùng Tử Địa', 'Na Hong-jin', 156, '2026-09-04', 'assets/movie_hope.jpg', 'Tại thị trấn cảng hẻo lánh Hope Port, người dân địa phương và lực lượng cảnh sát phải đối mặt với một phát hiện bí ẩn, kinh hoàng và cuộc chiến sinh tồn khốc liệt chống lại hiểm họa chưa từng có.'),
(7, 2, 'Bóng Ma Nhà Hát', 'Lê Công Sơn', 97, '2026-09-18', 'assets/movie_bongmanhahat.jpg', 'Xoay quanh câu chuyện của Tuấn – một chuyên viên bất động sản được giao nhiệm vụ vực dậy một nhà hát cũ bỏ hoang, nơi anh đối mặt với bóng ma nữ diễn viên Nhã và khởi đầu thương vụ marketing dở khóc dở cười giữa người và ma.'),
(8, 4, 'Conan Thiên Thần Sa Ngã Trên Xa Lộ', 'Hasui Takahiro', 110, '2026-07-24', 'assets/movie_conan.jpg', 'Những vụ án rượt đuổi nghẹt thở trên xa lộ Yokohama cùng chiếc mô tô đen bí ẩn Lucifer, cuốn Conan và đội tuần tra giao thông vào cuộc truy bắt sinh tử đầy kịch tính.'),
(9, 2, 'Clayface', 'Mike Flanagan', 110, '2026-10-30', 'assets/movie_clayface.png', 'Ác nhân bùn lầy Clayface bước ra từ bóng tối thành phố Gotham trong một tác phẩm kinh dị giật gân đầy ám ảnh về sự biến dạng của thể xác và tâm hồn.'),
(10, 2, 'Thiên Đường Tăm Tối', 'Yeon Sang-ho', 108, '2026-11-06', 'assets/movie_thienduong.png', 'Từ đạo diễn của bom tấn Train to Busan, câu chuyện rùng rợn và đau đớn khi người con trai đã chết bất ngờ quay trở về sau 9 năm mất tích.'),
(11, 4, 'MINIONS & Quái Vật', 'Pierre Coffin', 90, '2026-07-01', 'assets/movie_minions.jpg', 'Lấy bối cảnh Hollywood trước khi gặp Gru, bộ ba Minion Ed, James và Henry nuôi mộng làm đạo diễn phim quái vật, nhưng sự vụng về đã vô tình triệu hồi quái thú huyền thoại Gumi gieo rắc hỗn loạn khắp thế giới.'),
(12, 2, 'Quỷ Ăn Tạng 4: Hổ Tinh', 'Taweewat Wantha', 112, '2026-10-16', 'assets/movie_teeyod4.png', 'Cơn ác mộng Tee Yod trở lại kinh hoàng hơn bao giờ hết khi quỷ ăn tạng thức tỉnh cùng linh thú Hổ Tinh gieo rắc tai ương đẫm máu cho ngôi làng.'),
(13, 4, 'Toy Story 5', 'Andrew Stanton & Kenna Harris', 102, '2026-06-19', 'assets/movie_toystory5.jpg', 'Woody, Buzz Lightyear, Jessie và nhóm bạn đồ chơi quen thuộc bước vào cuộc phiêu lưu đầy thử thách khi phải đối đầu với sức hút công nghệ từ chiếc máy tính bảng thông minh Lilypad trong phòng ngủ của Bonnie.'),
(14, 4, 'Shaun the Sheep: Quái Lạ Ghé Nhà', 'Will Becher & Richard Phelan', 86, '2026-10-16', 'assets/movie_shaun.png', 'Khi trang trại Mossy Bottom bất ngờ đón tiếp một vị khách ngoài hành tinh dễ thương nhưng đầy tinh nghịch, Shaun cùng đàn cừu bước vào chuyến phiêu lưu vũ trụ giải cứu đầy kịch tính và hài hước.'),
(15, 3, 'Verity: Bí Mật Bị Chôn Vùi', 'Michael Showalter', 114, '2026-10-16', 'assets/movie_verity.png', 'Dựa trên tiểu thuyết trinh thám tâm lý bán chạy nhất toàn cầu, câu chuyện theo chân Lowen khi được thuê hoàn thành tác phẩm dang dở của nữ nhà văn Verity Crawford và phát hiện những bí mật đen tối đến rùng mình.'),
(16, 2, 'Heo Năm Móng', 'Lưu Thành Luân', 103, '2026-04-24', 'assets/movie_heonammong.jpg', 'Lấy cảm hứng từ truyền thuyết linh dị dân gian bí ẩn về Cô Năm Hợi tại miền Tây Nam Bộ, bộ phim xoay quanh lời nguyền quỷ dị về loài heo năm móng và vòng xoáy nghiệp báo kinh hoàng khi ranh giới giữa lòng tham và sự u mê của con người bị đánh thức.'),
(17, 1, 'Hành Trình Của MOANA', 'Thomas Kail', 115, '2026-07-10', 'assets/movie_moana.jpg', 'Phiên bản người đóng (Live-Action) hoành tráng của siêu phẩm Disney, theo chân cô gái dũng cảm Moana và á thần Maui vượt qua đại dương bao la để thực hiện sứ mệnh tổ tiên giao phó.'),
(18, 1, 'Phim Street Fighter', 'Kitao Sakurai', 118, '2026-10-16', 'assets/movie_streetfighter.jpg', 'Chuyển thể từ tựa game đối kháng huyền thoại, Ryu, Ken và Chun-Li bước vào giải đấu đẫm máu World Warrior Tournament để đối đầu thế lực hắc ám của thủ lĩnh tội phạm M. Bison.'),
(19, 4, 'Doraemon: Nobita và Lâu Đài Dưới Đáy Biển', 'Yajima Tetsuo', 102, '2026-05-22', 'assets/movie_doraemon.jpg', 'Chuyến cắm trại hè độc đáo dưới đáy biển sâu của Doraemon và nhóm bạn biến thành hành trình thám hiểm kỳ vĩ, đưa họ khám phá vương quốc bí ẩn Mu và đối đầu với hiểm họa đe dọa toàn bộ Trái Đất.'),
(20, 1, 'Hộ Linh Tráng Sĩ', 'Nguyễn Phan Quang Bình', 135, '2026-08-28', 'assets/movie_holinhtrangsi.jpg', 'Lấy bối cảnh thời Đinh Tiên Hoàng đột ngột băng hà, 7 vị hộ linh tráng sĩ nhận sứ mệnh tối mật vận chuyển 99 cỗ quan tài đi 7 hướng khác nhau nhằm đánh lừa kẻ thù, bảo vệ long mạch và bí mật lăng mộ Tiên Đế.'),
(21, 2, 'Vùng Đất Quỷ Dữ', 'Zach Cregger', 102, '2026-09-18', 'assets/movie_vungdatquydu.png', 'Từ đạo diễn của Barbarian và Weapons, câu chuyện kinh dị giật gân khi một cô gái thuê căn nhà qua đêm và vô tình đánh thức những bí mật đen tối ghê rợn ẩn dưới tầng hầm.'),
(22, 4, 'Cú Nhảy Kỳ Diệu', 'Daniel Chong', 104, '2026-03-13', 'assets/movie_cunhaykydieu.jpg', 'Mabel - cô gái trẻ yêu động vật đã tận dụng công nghệ đột phá để đưa ý thức của mình vào một chú hải ly robot, dấn thân vào thế giới hoang dã kỳ thú và mở ra cuộc phiêu lưu bảo vệ thiên nhiên đầy ắp tiếng cười.'),
(23, 2, 'Út Lan 2', 'Trần Trọng Dần', 98, '2026-09-25', 'assets/movie_utlan2.jpg', 'Nối tiếp thành công của phần 1, Út Lan 2 dẫn dắt khán giả vào câu chuyện kinh dị rùng rợn miền Tây sông nước với những hủ tục ma mị, lời nguyền rắn độc và bí mật kinh hoàng bị chôn giấu.'),
(24, 3, 'Anh Hùng', 'Võ Thạch Thảo', 115, '2026-04-24', 'assets/movie_anhhung.jpg', 'Tác phẩm điện ảnh kịch tính và sâu sắc xoay quanh Hùng - người cha đơn thân làm tài xế taxi vì túng quẫn chữa bệnh cho con gái mà vướng vào phi vụ dàn dựng cứu người, trở thành "anh hùng từ thiện tiền tỷ" gây chấn động dư luận.'),
(25, 1, 'Truy Tìm Long Diên Hương', 'Dương Minh Chiến', 105, '2026-11-14', 'assets/movie_longdienhuong.jpg', 'Bộ phim điện ảnh hành động - hài đặc sắc với sự tham gia của Quang Tuấn, Ma Ran Đô và nhóm Action C trong hành trình rượt đuổi nghẹt thở và dở khóc dở cười tại làng chài ven biển nhằm tranh đoạt khối long diên hương vô giá.'),
(26, 5, 'Backrooms: Thực Thể Quỷ Quyệt', 'Kane Parsons', 110, '2026-06-26', 'assets/movie_backrooms.png', 'Dựa trên hiện tượng creepypasta kinh dị mạng đình đám, câu chuyện theo chân những con người vô tình trượt chân khỏi thực tại rơi vào mê cung vô tận của những căn phòng màu vàng ám ảnh và đối đầu các thực thể quỷ quyệt nghẹt thở.'),
(27, 1, 'The Odyssey', 'Christopher Nolan', 172, '2026-07-17', 'assets/movie_theodyssey.png', 'Tuyệt phẩm sử thi hành động của đạo diễn Christopher Nolan chuyển thể từ sử thi Hy Lạp kinh điển, theo chân người hùng Odysseus trong hải trình vượt qua muôn trùng hiểm nguy và quái vật thần thoại để trở về quê hương sau chiến tranh thành Troy.'),
(28, 2, 'Phí Phông: Quỷ Máu Rừng Thiêng', 'Đỗ Quốc Trung', 120, '2026-04-24', 'assets/movie_phiphong.jpg', 'Truyền thuyết ghê rợn miền sơn cước về loài quỷ khát máu Phí Phông, khi hai anh em pháp sư bước vào vùng rừng thiêng nước độc để giải cứu người mẹ và đối mặt với nghi thức ma quái rùng rợn.'),
(29, 4, 'Tiểu Yêu Quái Núi Lãng Lãng', 'Vu Thủy', 118, '2026-01-23', 'assets/movie_tieuyeuquainuilanglang.png', 'Tuyệt tác hoạt hình 2D độc đáo lấy cảm hứng từ thế giới Tây Du Ký dưới góc nhìn của những tiểu yêu quái vô danh dưới đáy xã hội tại núi Lãng Lãng, mang đến câu chuyện châm biếm, cảm động và đầy tính nhân văn.'),
(30, 3, 'Hẹn Em Ngày Nhật Thực', 'Lê Thiện Viễn', 118, '2026-04-03', 'assets/movie_henemngaynhatthuc.jpg', 'Lấy bối cảnh xóm đạo Trà Mây yên bình qua hai cột mốc năm 1989 và 1995, bộ phim khắc họa câu chuyện tình yêu đầy trắc trở nhưng sâu sắc, day dứt giữa An Thiên và Thiên Ân trước ranh giới định kiến tôn giáo và đức tin.');

INSERT INTO `showtimes` (`id`, `movie_id`, `cinema_id`, `room_name`, `show_date`, `show_time`, `price`) VALUES
-- Phim 1: Chị Chị Em Em 3
(1, 1, 1, 'Phòng IMAX 01', '2026-11-06', '18:00:00', 95000),
(2, 1, 1, 'Phòng IMAX 01', '2026-11-06', '20:30:00', 95000),
(3, 1, 2, 'Phòng CineComfort 02', '2026-11-06', '19:15:00', 85000),
(4, 1, 3, 'Phòng 2D Chuẩn 01', '2026-11-06', '20:00:00', 80000),

-- Phim 2: Trại Buôn Người
(5, 2, 1, 'Phòng GoldClass 03', '2026-11-06', '17:30:00', 110000),
(6, 2, 3, 'Phòng 2D Chuẩn 02', '2026-11-06', '19:00:00', 80000),
(7, 2, 4, 'Phòng Onyx 04', '2026-11-07', '21:00:00', 90000),

-- Phim 3: Án Mạng Karaoke
(8, 3, 2, 'Phòng 2D Chuẩn 03', '2026-11-06', '21:30:00', 85000),
(9, 3, 3, 'Phòng 2D Chuẩn 01', '2026-11-06', '22:15:00', 80000),
(10, 3, 4, 'Phòng 2D Chuẩn 03', '2026-11-06', '20:15:00', 85000),

-- Phim 4: Bò Sữa Bay
(11, 4, 1, 'Phòng IMAX 01', '2026-11-06', '19:00:00', 95000),
(12, 4, 2, 'Phòng CineComfort 02', '2026-11-06', '20:15:00', 85000),
(13, 4, 3, 'Phòng 2D Chuẩn 02', '2026-11-06', '18:15:00', 80000),
(14, 4, 4, 'Phòng Onyx 04', '2026-11-06', '21:30:00', 90000),

-- Phim 5: Godzilla Trừ Không
(15, 5, 1, 'Phòng IMAX 01', '2026-11-07', '18:45:00', 95000),
(16, 5, 2, 'Phòng CineComfort 02', '2026-11-07', '20:00:00', 85000),
(17, 5, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '19:30:00', 80000),
(18, 5, 4, 'Phòng Onyx 04', '2026-11-07', '21:45:00', 90000),

-- Phim 6: Hope Vùng Tử Địa
(19, 6, 1, 'Phòng IMAX 01', '2026-11-07', '17:15:00', 95000),
(20, 6, 2, 'Phòng CineComfort 02', '2026-11-07', '21:15:00', 85000),
(21, 6, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '18:30:00', 80000),
(22, 6, 4, 'Phòng Onyx 04', '2026-11-07', '20:15:00', 90000),

-- Phim 7: Bóng Ma Nhà Hát
(23, 7, 1, 'Phòng GoldClass 03', '2026-11-07', '19:15:00', 110000),
(24, 7, 2, 'Phòng 2D Chuẩn 03', '2026-11-07', '21:45:00', 85000),
(25, 7, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '22:30:00', 80000),
(26, 7, 4, 'Phòng Onyx 04', '2026-11-07', '20:45:00', 90000),

-- Phim 8: Conan Thiên Thần Sa Ngã Trên Xa Lộ
(27, 8, 1, 'Phòng IMAX 01', '2026-11-07', '16:30:00', 95000),
(28, 8, 2, 'Phòng CineComfort 02', '2026-11-07', '17:45:00', 85000),
(29, 8, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '16:00:00', 80000),
(30, 8, 4, 'Phòng Onyx 04', '2026-11-07', '18:15:00', 90000),

-- Phim 9: Clayface
(31, 9, 1, 'Phòng IMAX 01', '2026-11-07', '21:00:00', 95000),
(32, 9, 2, 'Phòng CineComfort 02', '2026-11-07', '18:15:00', 85000),
(33, 9, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '20:45:00', 80000),
(34, 9, 4, 'Phòng Onyx 04', '2026-11-07', '22:15:00', 90000),

-- Phim 10: Thiên Đường Tăm Tối
(35, 10, 1, 'Phòng GoldClass 03', '2026-11-07', '20:15:00', 110000),
(36, 10, 2, 'Phòng CineComfort 02', '2026-11-07', '19:45:00', 85000),
(37, 10, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '21:30:00', 80000),
(38, 10, 4, 'Phòng Onyx 04', '2026-11-07', '19:00:00', 90000),

-- Phim 11: MINIONS & Quái Vật
(39, 11, 1, 'Phòng IMAX 01', '2026-11-07', '15:15:00', 95000),
(40, 11, 2, 'Phòng CineComfort 02', '2026-11-07', '16:30:00', 85000),
(41, 11, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '17:00:00', 80000),
(42, 11, 4, 'Phòng Onyx 04', '2026-11-07', '17:30:00', 90000),

-- Phim 12: Quỷ Ăn Tạng 4: Hổ Tinh
(43, 12, 1, 'Phòng GoldClass 03', '2026-11-07', '22:00:00', 110000),
(44, 12, 2, 'Phòng CineComfort 02', '2026-11-07', '22:30:00', 85000),
(45, 12, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '20:00:00', 80000),
(46, 12, 4, 'Phòng Onyx 04', '2026-11-07', '21:15:00', 90000),

-- Phim 13: Toy Story 5
(47, 13, 1, 'Phòng IMAX 01', '2026-11-07', '14:00:00', 95000),
(48, 13, 2, 'Phòng CineComfort 02', '2026-11-07', '15:15:00', 85000),
(49, 13, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '18:45:00', 80000),
(50, 13, 4, 'Phòng Onyx 04', '2026-11-07', '16:45:00', 90000),

-- Phim 14: Shaun the Sheep: Quái Lạ Ghé Nhà
(51, 14, 1, 'Phòng IMAX 01', '2026-11-07', '10:00:00', 95000),
(52, 14, 2, 'Phòng CineComfort 02', '2026-11-07', '14:15:00', 85000),
(53, 14, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '11:30:00', 80000),
(54, 14, 4, 'Phòng Onyx 04', '2026-11-07', '15:00:00', 90000),

-- Phim 15: Verity: Bí Mật Bị Chôn Vùi
(55, 15, 1, 'Phòng GoldClass 03', '2026-11-07', '18:00:00', 110000),
(56, 15, 2, 'Phòng CineComfort 02', '2026-11-07', '20:30:00', 85000),
(57, 15, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '19:15:00', 80000),
(58, 15, 4, 'Phòng Onyx 04', '2026-11-07', '21:00:00', 90000),

-- Phim 16: Heo Năm Móng
(59, 16, 1, 'Phòng GoldClass 03', '2026-11-07', '21:30:00', 110000),
(60, 16, 2, 'Phòng CineComfort 02', '2026-11-07', '22:45:00', 85000),
(61, 16, 3, 'Phòng 2D Chuẩn 03', '2026-11-07', '20:45:00', 80000),
(62, 16, 4, 'Phòng Onyx 04', '2026-11-07', '22:30:00', 90000),

-- Phim 17: Hành Trình Của MOANA
(63, 17, 1, 'Phòng IMAX 01', '2026-11-07', '13:00:00', 95000),
(64, 17, 2, 'Phòng CineComfort 02', '2026-11-07', '16:00:00', 85000),
(65, 17, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '14:30:00', 80000),
(66, 17, 4, 'Phòng Onyx 04', '2026-11-07', '16:15:00', 90000),

-- Phim 18: Phim Street Fighter
(67, 18, 1, 'Phòng IMAX 01', '2026-11-07', '19:30:00', 95000),
(68, 18, 2, 'Phòng CineComfort 02', '2026-11-07', '21:45:00', 85000),
(69, 18, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '18:00:00', 80000),
(70, 18, 4, 'Phòng Onyx 04', '2026-11-07', '20:15:00', 90000),

-- Phim 19: Doraemon: Nobita và Lâu Đài Dưới Đáy Biển
(71, 19, 1, 'Phòng IMAX 01', '2026-11-07', '11:15:00', 95000),
(72, 19, 2, 'Phòng CineComfort 02', '2026-11-07', '13:30:00', 85000),
(73, 19, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '12:00:00', 80000),
(74, 19, 4, 'Phòng Onyx 04', '2026-11-07', '14:45:00', 90000),

-- Phim 20: Hộ Linh Tráng Sĩ
(75, 20, 1, 'Phòng IMAX 01', '2026-11-07', '17:00:00', 95000),
(76, 20, 2, 'Phòng CineComfort 02', '2026-11-07', '18:30:00', 85000),
(77, 20, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '19:15:00', 80000),
(78, 20, 4, 'Phòng Onyx 04', '2026-11-07', '15:30:00', 90000),

-- Phim 21: Vùng Đất Quỷ Dữ
(79, 21, 1, 'Phòng GoldClass 03', '2026-11-07', '22:15:00', 110000),
(80, 21, 2, 'Phòng CineComfort 02', '2026-11-07', '23:00:00', 85000),
(81, 21, 3, 'Phòng 2D Chuẩn 03', '2026-11-07', '21:15:00', 80000),
(82, 21, 4, 'Phòng Onyx 04', '2026-11-07', '22:45:00', 90000),

-- Phim 22: Cú Nhảy Kỳ Diệu
(83, 22, 1, 'Phòng IMAX 01', '2026-11-07', '09:30:00', 95000),
(84, 22, 2, 'Phòng CineComfort 02', '2026-11-07', '10:45:00', 85000),
(85, 22, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '13:15:00', 80000),
(86, 22, 4, 'Phòng Onyx 04', '2026-11-07', '11:00:00', 90000),

-- Phim 23: Út Lan 2
(87, 23, 1, 'Phòng GoldClass 03', '2026-11-07', '21:00:00', 110000),
(88, 23, 2, 'Phòng 2D Chuẩn 03', '2026-11-07', '22:15:00', 85000),
(89, 23, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '20:30:00', 80000),
(90, 23, 4, 'Phòng Onyx 04', '2026-11-07', '23:00:00', 90000),

-- Phim 24: Anh Hùng
(91, 24, 1, 'Phòng IMAX 01', '2026-11-07', '18:15:00', 95000),
(92, 24, 2, 'Phòng CineComfort 02', '2026-11-07', '19:45:00', 85000),
(93, 24, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '17:30:00', 80000),
(94, 24, 4, 'Phòng Onyx 04', '2026-11-07', '20:00:00', 90000),

-- Phim 25: Truy Tìm Long Diên Hương
(95, 25, 1, 'Phòng IMAX 01', '2026-11-07', '16:00:00', 95000),
(96, 25, 2, 'Phòng CineComfort 02', '2026-11-07', '17:15:00', 85000),
(97, 25, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '19:00:00', 80000),
(98, 25, 4, 'Phòng Onyx 04', '2026-11-07', '21:15:00', 90000),

-- Phim 26: Backrooms: Thực Thể Quỷ Quyệt
(99, 26, 1, 'Phòng IMAX 01', '2026-11-07', '21:30:00', 95000),
(100, 26, 2, 'Phòng CineComfort 02', '2026-11-07', '22:00:00', 85000),
(101, 26, 3, 'Phòng 2D Chuẩn 03', '2026-11-07', '20:15:00', 80000),
(102, 26, 4, 'Phòng Onyx 04', '2026-11-07', '23:15:00', 90000),

-- Phim 27: The Odyssey
(103, 27, 1, 'Phòng IMAX 01', '2026-11-07', '13:00:00', 110000),
(104, 27, 2, 'Phòng CineComfort 02', '2026-11-07', '14:30:00', 95000),
(105, 27, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '16:15:00', 85000),
(106, 27, 4, 'Phòng Onyx 04', '2026-11-07', '18:00:00', 100000),

-- Phim 28: Phí Phông: Quỷ Máu Rừng Thiêng
(107, 28, 1, 'Phòng GoldClass 03', '2026-11-07', '19:30:00', 110000),
(108, 28, 2, 'Phòng CineComfort 02', '2026-11-07', '20:45:00', 85000),
(109, 28, 3, 'Phòng 2D Chuẩn 02', '2026-11-07', '21:00:00', 80000),
(110, 28, 4, 'Phòng Onyx 04', '2026-11-07', '22:30:00', 90000),

-- Phim 29: Tiểu Yêu Quái Núi Lãng Lãng
(111, 29, 1, 'Phòng IMAX 01', '2026-11-07', '08:30:00', 95000),
(112, 29, 2, 'Phòng CineComfort 02', '2026-11-07', '09:45:00', 85000),
(113, 29, 3, 'Phòng 2D Chuẩn 01', '2026-11-07', '10:30:00', 80000),
(114, 29, 4, 'Phòng Onyx 04', '2026-11-07', '12:15:00', 90000),

-- Phim 30: Hẹn Em Ngày Nhật Thực
(115, 30, 1, 'Phòng GoldClass 03', '2026-11-07', '15:00:00', 110000),
(116, 30, 2, 'Phòng CineComfort 02', '2026-11-07', '16:30:00', 85000),
(117, 30, 3, 'Phòng 2D Chuẩn 03', '2026-11-07', '18:45:00', 80000),
(118, 30, 4, 'Phòng Onyx 04', '2026-11-07', '19:30:00', 90000);

-- Tài khoản mẫu (Mật khẩu: 123456)
INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`) VALUES
(1, 'Nguyễn Văn A', 'khachhang@gmail.com', '0987654321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Đặt vé mẫu (Ghế B4, B5 đã được đặt trước ở suất chiếu 1)
INSERT INTO `bookings` (`booking_code`, `user_id`, `showtime_id`, `seats`, `total_price`, `payment_method`, `payment_status`) VALUES
('VE20261105001', 1, 1, 'B4, B5', 190000, 'VietQR (Chuyển khoản ngân hàng)', 'Đã thanh toán');

