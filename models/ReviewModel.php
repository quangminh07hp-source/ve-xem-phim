<?php
class ReviewModel {
    // Dữ liệu bài bình luận phim (nội dung tự viết, 10 bài / trang, 3 trang)
    private $reviews = [
        [
            'title' => 'Án Mạng Karaoke: Thành Công Bất Ngờ Với Hài Đen',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/review_amk_1.jpg',
            'excerpt' => 'Án Mạng Karaoke mạnh dạn đánh vào chủ đề khó với phim chiếu rạp Việt – hài đen. Đạo diễn Hoàng Lê dùng cái chết của một phụ nữ mê karaoke ở vùng núi hoang vắng để mở ra hàng loạt bí mật đằng sau.',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => 'Án Mạng Karaoke mạnh dạn đánh vào chủ đề khó với phim chiếu rạp Việt – hài đen. Đạo diễn Hoàng Lê dùng cái chết của một phụ nữ mê karaoke ở vùng núi hoang vắng để mở ra hàng loạt bí mật đằng sau. Bà Thủy (Vân Dung) cùng những người hàng xóm Trực (Thanh Sơn), Vy (Trịnh Thảo), bà Bê (Tuyền Mập), Mắm (Tạ Lâm), Nhĩ (Quỳnh Lý), Tiểu Bảo Quốc (ông Chín) theo chân Tâm (Đoàn Thiên Ân) lên núi “chữa lành”. Tại đây, họ gặp thầy Nguyện Giang (Đại Nghĩa) và bà Dung Gà (Phương Dung). Đam mê hát karaoke ngấm vào máu, bà Thủy chẳng ngần ngại biến chốn linh thiêng thành “phòng hát thiên nhiên”. Thế nhưng, sau một đêm “mở máy” liên tục, cả xóm phát hiện bà bị sát hại với chiếc micro bị cắm vào miệng. Ai là hung thủ? Là kẻ xa lạ hay một trong những người có mặt tại khu thiền hôm đó? Dù thế nào, chắc chắn rằng, kẻ thủ ác rất căm thù tiếng hát của nạn nhân. Đất diễn không nhiều nhất nhưng lại là linh hồn tác phẩm, đảm nhận hoàn hảo vai trò vừa phản diện vừa gây hài cũng vừa là nạn nhân vụ án là nghệ sĩ Vân Dung. Sự duyên dáng, hài hước, xen lẫn tí ngoa ngoắt được chị “gia giảm” vừa đủ cho bà Thủy. Khán giả biết bà Thủy chua ngoa đanh đá, chứng kiến sự độc đoán đến mức độc ác của bà nhưng lại khó lòng ghét nổi. Ngay từ khi xây dựng hình tượng, bà Thủy do ekip làm phim đo ni đóng giày cho nghệ sĩ Vân Dung.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_amk_2.jpg',
                    'caption' => 'Nghệ sĩ Vân Dung – linh hồn diễn xuất và nguồn cơn bi kịch trong Án Mạng Karaoke'
                ],
                [
                    'type' => 'text',
                    'content' => 'Nhà sản xuất phim Mai Bảo Ngọc dành cho nghệ sĩ Vân Dung vô số lời tán thưởng: “Chị sở hữu khả năng diễn hài bậc thầy, nhưng đồng thời cũng có nội lực diễn xuất rất lớn để tạo nên một nhân vật vừa khiến khán giả bật cười, vừa đủ sức dẫn dắt toàn bộ câu chuyện của một vụ án mạng. Với tôi, chị Vân Dung thực sự là một “bảo chứng diễn xuất”. Sự chuyên nghiệp, khả năng xử lý tâm lý nhân vật và cảm giác nhịp điệu trong từng phân cảnh của chị là điều không phải diễn viên nào cũng có. Điều khiến chúng tôi rất vui là ngay khi nghe ý tưởng về Án Mạng Karaoke, chị gần như đồng ý ngay lập tức vì thấy đây là một dự án thú vị và khác biệt. Chị cũng rất hào hứng khi được thử sức với một màu sắc hoàn toàn mới, nơi hài hước và trinh thám đan xen trong cùng một nhân vật”. Chắc chắn rằng, bà Thủy là người đáng nhớ nhất Án Mạng Karaoke. Dĩ nhiên, nhớ nhất là câu hát Khúc Tình Nồng. Chắc chắn, khán giả sau khi rời rạp chiếu phim vẫn văng vẳng giai điệu “Hãy lắng nghe khúc nhạc…”'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_amk_3.jpg',
                    'caption' => 'Đoàn Thiên Ân thể hiện nhân vật Tâm “tẩm ngẩm tầm ngầm” đầy tự nhiên'
                ],
                [
                    'type' => 'text',
                    'content' => 'Cũng đặc sắc chẳng thua bà Thủy bao nhiêu, Tâm tiếp tục giúp Đoàn Thiên Ân ghi thêm một cái tên vào danh sách vai diễn ấn tượng. Có thể nói, nàng hoa hậu là trường hợp đặc biệt may mắn. Từ ngày lấn sân sang làng điện ảnh, từng nhân vật đều rất đáng nhớ. Đó là nàng Thúy Vân mạnh mẽ, hài hước (Nụ Hôn Bạc Tỷ), Thiên Ân cá tính, dám yêu dám hận (Hẹn Em Ngày Nhật Thực) và giờ là cô Tâm “tẩm ngẩm tầm ngầm” (Án Mạng Karaoke). So tài cùng các bạn diễn dày dạn kinh nghiệm, tham gia đủ phim từ truyền hình – điện ảnh – kịch sân khấu, Thiên Ân vẫn còn cần học hỏi nhiều. Thế nhưng, Tâm vẫn rất nổi bật và không bị khớp.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_amk_4.jpg',
                    'caption' => 'Thanh Sơn hoá thân xuất sắc vào anh Trực nhiều góc khuất tâm lý'
                ],
                [
                    'type' => 'text',
                    'content' => '“Nam tiến” vài năm nay, Trực ắt hẳn là vai ghi dấu ấn nhất của Thanh Sơn sau anh cảnh vệ Bình (Tử Chiến Trên Không). Nhờ kĩ năng diễn xuất được bảo chứng sau nhiều năm “chinh chiến” ở hãng phim VFC, Thanh Sơn chẳng mấy khó khăn để hóa thân vào anh Trực cơ bắp, phức tạp, nhiều bí mật. Trực là chồng sắp cưới của Vy nhưng lại có quan hệ bất chính với bà Thủy. Cảnh nóng giữa Trực và bà Thủy cũng là một điểm nhấn đáng nhớ trong phim. Chỉ vài phút nhưng khiến người xem vô cùng hồi hộp, căng thẳng. Với dàn diễn viên chuyên nghiệp và hợp vai, Án Mạng Karaoke không chỉ thu hút ở tuyến chính mà cả phụ cũng rất hấp dẫn. Kịch bản chia đồng đều, giúp mỗi người đều có điểm nhấn. Câu chuyện bên lề xây dựng hợp lí làm nổi bật động cơ giết người, đưa khán giả vào mê cung, nào biết ai là kẻ ác thật sự. Các nghệ sĩ Tiểu Bảo Quốc, Đại Nghĩa, Tuyền Mập, Trịnh Thảo, Quỳnh Lý, Tạ Lâm… đều tròn vai, tạo nên nét hấp dẫn riêng. Mỗi nghi phạm cuốn hút theo một cách khác nhau. Kịch bản Án Mạng Karaoke gãy gọn, vừa đủ, ít sa đà vào những màn đối thoại dài dòng. 96 phút hấp dẫn và gay cấn liên tục. Biên kịch xoay khán giả như chong chóng, vừa đặt giả thuyết này đã có giả thuyết khác thuyết phục hơn, vừa nhận định người này là hung thủ liền lộ ra chứng cứ ngoại phạm gần như chắc chắn. Án Mạng Karaoke ghi hình tại núi Chứa Chan. Ekip làm phim hết sức kính nghiệp khi vận chuyển đến 16 tấn thiết bị lên núi hoàn toàn bằng sức người. Nhóm thiết kế phải mang vật liệu phù hợp từ chân núi, đi hàng chục cây số lên núi để tạo bối cảnh. Mỗi người mang gùi 20 kg, mỗi ngày đi 8-10 lượt. Đây là cố gắng rất lớn để có thể truyền tải những thước phim chân thật và sống động nhất. Mạnh dạn chọn đề tài mới lạ, tuyển diễn viên hợp vai, tâm huyết khi xây dựng bối cảnh… Án Mạng Karaoke chắc chắn sẽ khiến khán giả ngỡ ngàng, bất ngờ, bật ngửa bởi 96 phút bất ngờ từ đầu đến cuối.'
                ]
            ]
        ],
        [
            'title' => 'Trại Buôn Người: Bạo Lực, Khốc Liệt Đầy Mãn Nhãn!',
            'genre' => 'Hành Động',
            'thumb' => 'assets/review_tbn_1.jpg',
            'excerpt' => 'Trại Buôn Người đem tới thông điệp cảnh tỉnh người trẻ rằng: cái bẫy ngọt ngào nhất đôi khi đến từ dưới vỏ bọc giả tạo của những điều tưởng chừng tốt đẹp nhất.',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => 'Việc nhẹ lương cao, không yêu cầu bằng cấp trình độ, lộ trình thăng tiến rõ ràng. Hoàn thành KPI được thưởng nóng lập tức, bao ăn ở. Các chuyên viên giao dịch quốc tế tại đây sẽ vừa học vừa làm, không ai đợi ai hết. Môi trường cạnh tranh khá khốc liệt.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tbn_2.jpg',
                    'caption' => 'Bên trong Trại Buôn Người – nơi những con mồi ngây thơ bị bóc lột không thương tiếc'
                ],
                [
                    'type' => 'text',
                    'content' => 'Vậy nếu không làm đủ chỉ tiêu thì thế nào? Bị sa thải, không! Hiểu được kinh tế khó khăn của người lao động nên sẽ không ai bị bỏ lại. Cơ hội mới lập tức mở ra, ai không hoàn thành mục tiêu công việc thì sẽ được thuyên chuyển sang công ty khác, chỉ cần nỗ lực biết đâu sẽ thành công. Thế còn thậm chí dù được hỗ trợ đưa sang nơi mới nhưng thành tích vẫn quá yếu kém thì phải làm sao? Cũng chẳng sao cả, bất kỳ người nào cũng có giá trị riêng của họ. Phẩm chất quý giá nhất của một nhân sự là gì? Là thái độ, là “tấm lòng”. Đúng vậy, “bộ đồ lòng” hay còn gọi là nội tạng chẳng phải rất đáng giá hay sao. Sau nhiều đợt điều chỉnh vị trí, đến cuối cùng nếu nhân viên không cho ra hiệu quả thì đem đi bán lấy tạng! Nếu đủ gan dạ và vẫn muốn trải nghiệm loại việc làm đậm tính “nhân văn” kia thì chào mừng đến với Tập Đoàn Chăn Nuôi Đa Quốc Gia M. Hoặc nói ngắn gọn là “ổ lừa đảo”. Châm ngôn ở đây đơn giản: làm nhiều ăn nhiều, làm ít ăn ít, còn không làm mà đòi có ăn thì chỉ có ăn phân! Chính vì tạo ra ảo tưởng công ăn việc làm ổn định, có tiền đem về xây nhà mà tập đoàn M không tốn chút sức nào đã chiêu mộ thành công hàng trăm “tình nguyện viên”. Út Đẹt em ruột thằng Ny nằm trong số con mồi bị dụ. Vậy là mô típ anh trai đi cứu em gái và hành trình giải thoát cho các nạn nhân xấu số chính thức bắt đầu ở Trại Buôn Người. Thứ đáng kinh tởm nhất ở Trại Buôn Người không đến bởi sự máu me, bạo lực mà đến từ nhận thức của các tay quản lý tại đây. Chúng thuộc tầng lớp thượng đẳng và xem nguồn nhân lực đáng thương kia là động vật bậc thấp như bò – heo.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tbn_3.jpg',
                    'caption' => 'Những trường đoạn bạo động, phản kháng nghẹt thở và chân thực đến rợn người'
                ],
                [
                    'type' => 'text',
                    'content' => 'Cùng là con người nhưng hành vi của tổng quản hay tay bảo kê lại mang tính chất áp đặt ra lệnh, cưỡng chế mặc cho những lời van xin, tiếng khóc than năn nỉ có to lớn, đau đớn đến mấy. Hệ thống pháp luật tại quốc gia Cat Nation cũng không làm gì được Tập Đoàn Chăn Nuôi Đa Quốc Gia M, bởi chi nhánh tại đây hoạt động tinh vi dưới vỏ bọc của doanh nghiệp quốc tế cùng hồ sơ trong sạch hoàn toàn. Tọa độ của các “chuồng trại” cũng được đặt ở nhiều địa bàn ẩn sâu khu hoang vắng, lợi dụng địa thế xung quanh che giấu tội ác Bên trong Trại Buôn Người tựa như một thế giới thu nhỏ với nhiều mảnh đời bất hạnh có số phận riêng. Là một cậu trai bị khuyết tật thần kinh nhưng vẫn bị bóc lột dã man không thương tiếc. Là một người mẹ vĩ đại với tình mẫu tử thiêng liêng chủ động “bị lừa” để có dịp gần con trai mình hơn. Ngoài ra cũng có những cuộc tình tồn tại lay lắt qua ngày giữa nghịch cảnh trớ trêu. Lại có những thân phận mang trong mình sứ mệnh cao cả, giữ vững trọng trách cứu rỗi và chấm dứt chuỗi ngày kinh hoàng. Chân dung người phụ nữ thì càng bị chà đạp hơn cả, họ bị đối xử như công cụ thỏa mãn sinh lý. Địa ngục trần gian được đạo diễn Dương Bảo Anh xây dựng nơi Trại Buôn Người gây căm phẫn tột độ. Lời khen đầu tiên dành cho dự án Trại Buôn Người chính là ở sự đầu tư quy mô chỉn chu vào bối cảnh cùng lực lượng đông đảo dàn diễn viên đầy ấn tượng. Nhờ vào số lượng “tù nhân” đạt chất lượng cao nên hầu hết trường đoạn bạo động được khắc họa chân thực đến rợn người. Từng đòn roi, từng cú đấm đá tra tấn man rợ đến mức đôi khi khiến người xem nhíu mày, che mắt vì quá sống động. Steven Nguyễn đảm nhận các pha “tương tác” khó nhằn chủ chốt của phim. Từ tay đua bò ở cảnh mở đầu cho đến các màn “tả xung hữu đột” như chạy xe máy lao vào ô tô, đơn thân độc mã xông vào sào huyệt của địch giải cứu anh em. Thể hình cao lớn cùng cơ bắp vạm vỡ hứa hẹn Steven Nguyễn sẽ là hình mẫu ngôi sao hành động mới của điện ảnh Việt. Kết hợp với nhân vật Ny của Steven Nguyễn còn có Báu (Trần Minh Hoàng), Tùng (Tùng Mint) và Hiếu (Võ Đình Hiếu) đóng vai trò đối trọng với tay giang hồ Mony (Kore Hải Anh). Có thể gọi đây là cuộc hội ngộ đầy thú vị giữa Hùng – Long – Phong - Bá cùng Hắc Hưng.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tbn_4.jpg',
                    'caption' => 'Những pha hành động nghẹt thở và cuộc chiến sinh tồn khốc liệt'
                ],
                [
                    'type' => 'text',
                    'content' => 'Tổng quản của Tập Đoàn Chăn Nuôi Đa Quốc Gia là Tài (Quách Ngọc Ngoan đóng) là tên phản diện đáng gờm gây hoang mang cho các khán giả. Hắn có đầu óc, võ nghệ cao cường, dã tâm thâm sâu và máu hiếu chiến tàn nhẫn không khoan nhượng. Quách Ngọc Ngoan bằng tài năng diễn xuất của mình đã mang đến một sự áp đảo tâm lý đáng sợ đầy ám ảnh mỗi khi tên tay sai Tài xuất hiện. Nhìn chung, Trại Buôn Người là một phim hay với thông điệp cảnh tỉnh người trẻ rằng: cái bẫy ngọt ngào nhất đôi khi đến từ dưới vỏ bọc giả tạo của những điều tưởng chừng tốt đẹp nhất.'
                ]
            ]
        ],
        [
            'title' => 'Truy Tìm Long Diên Hương: Võ Thuật - Hài Dẫn Đầu Màn Ảnh Việt',
            'genre' => 'Hành Động',
            'thumb' => 'assets/review_ttldh_1.jpg',
            'excerpt' => 'Mới đây, dòng phim võ thuật – hài lại tiếp tục là điểm sáng rực rỡ tô vẽ thêm sự hoàn hảo cho phòng vé năm nay. Vậy Truy Tìm Long Diên Hương có gì đặc biệt?',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_ttldh_2.jpg',
                    'caption' => 'Bối cảnh đền thờ ông Nam Hải và truyền thuyết bảo vật Long Diên Hương'
                ],
                [
                    'type' => 'text',
                    'content' => 'Không còn xoay quanh đề tài gia đình – tình cảm từng tạo cơn sốt như Bố Già hay Bộ Tứ Báo Thủ, cũng không khai thác triệt để nỗi sợ tâm linh như Quỷ Cẩu… Đến thời điểm hiện tại, khán giả có cơ hội trải nghiệm hào khí dân tộc thời chiến thông qua Địa Đạo và trận chiến 81 ngày đêm bảo vệ Thành Cổ Quảng Trị vẻ vang lịch sử. Trước đó, Thám Tử Kiên cũng làm mát lòng người hâm mộ thể loại trinh thám và hứa hẹn mở ra cánh cửa cho một franchise đỉnh cao về vị công sai án sát sứ lừng danh. Thậm chí, chủ đề không tặc – khủng bố đã có Tử Chiến Trên Không cực kỳ ấn tượng, đem đến những giây phút căng thẳng trong cuộc chiến cân não giữa hai phe thiện – ác. Mới đây, dòng phim võ thuật – hài lại tiếp tục là điểm sáng rực rỡ tô vẽ thêm sự hoàn hảo cho phòng vé năm nay. Vậy Truy Tìm Long Diên Hương có gì đặc biệt? Phim lấy bối cảnh những năm 2000, tại đền thờ ông Nam Hải ở một làng chài ven biển nơi người dân khấn bái thành khẩn cầu bình an và tin vào Long Diên Hương. Tương truyền, Long Diên Hương như món thánh vật bảo vệ làng trước mọi hiểm nguy, giúp cho ngư dân thuận buồm xuôi gió trước mỗi chuyến ra khơi. Tâm là người trông coi đền, ba của Tâm từng đánh thắng cướp biển nên cả làng tôn vinh ông như anh hùng của xứ. Sau nhiều năm lên Sài Gòn làm việc, Tuấn – em trai của Tâm với biệt danh Tuấn Mô Đen có dịp quay về thăm quê hương. Nhìn cậu em phát đạt trưởng thành nên Tâm rất vui và an lòng. Chuyện có ngờ, thằng Tuấn ở thành phố học thói đua đòi ăn chơi, xả láng tiền vào bài bạc để rồi mang nợ. Túng quá làm liều, Tuấn về làng trộm Long Diên Hương với ý định đem bán trả nợ. Thế là Tâm và hảo bằng hữu của mình là Hoàng tức tốc bắt xe đò đi tìm Tuấn. Lạ nước lạ cái nơi đô thị xa hoa, Tâm phải nhờ đến sự hỗ trợ của Út Linh – tiểu thương bán cá ngoài chợ, hy vọng cô phụ anh “moi” ra được tung tích của đứa em trời đánh.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ttldh_3.jpg',
                    'caption' => 'Tâm tìm lại được đứa em trai ngỗ nghịch Tuấn Mô Đen'
                ],
                [
                    'type' => 'text',
                    'content' => 'Đến khi tìm thấy Tuấn thì lúc này cả nhóm 4 người phải đối mặt với tay giang hồ khét tiếng tên Cường Liều. À thì không phải một mình thằng Cường, còn phải tính luôn nguyên băng đàn em dưới trướng nó. Vậy là chuyến đi “cứu” Long Diên Hương tưởng chừng dễ ợt thì giờ đây rắc rối chồng chất bởi tính phức tạp của câu chuyện: ai là kẻ chủ mưu đứng sau tất cả muốn thâu tóm Long Diên Hương! Không sở hữu cốt truyện quá mới lạ, chẳng cần nhiều “sao” bảo chứng, Truy Tìm Long Diên Hương ăn điểm bởi cách đạo diễn “ra đòn” quá đẳng cấp. Điều đầu tiên cần nhắc chính là tính chất “chưa từng có”. Bởi lẽ trước Truy Tìm Long Diên Hương, thật sự hiếm có tựa phim nào khắc họa tuyệt đối lối dàn dựng đánh võ xen kẽ nét hài hước duyên dáng. Đội ngũ thành viên nhóm Action C vốn nổi tiếng nhờ thực hiện các phim ngắn trên nền tảng online. Họ gây chú ý bởi các màn chỉ đạo võ thuật đậm chất thực chiến, đi kèm là phong cách gây cười lấy cảm hứng từ style phim Hongkong thập niên 80 – 90 của Thành Long, Hồng Kim Bảo và “Vua hài” Châu Tinh Trì. Chính nhờ xuất phát điểm cùng chung đam mê, nên khi bước sang màn ảnh rộng, sở trường đánh đấm trở thành điều kiện thuận lợi để họ thoải mái trổ tài và giới thiệu tới công chúng chất riêng của mình. Thương hiệu Action C vốn uy tín giờ càng có thêm thiện cảm của đám đông khi phim mới Truy Tìm Long Diên Hương đã hoàn thành xuất sắc vai trò cần có của một cuốn phim: tính giải trí và mãn nhãn trong các pha hành động. Mỗi chiêu thức tung ra đều được quay với chuyển động camera hạn chế tối đa, không cắt cảnh. Nhờ vậy, người xem quan sát trọn vẹn từ khoảnh khắc vung cước – múa quyền, cho đến khi đối phương trúng “chưởng” đầy chân thật. Nhân vật thấm đòn, ai ngồi trước màn hình cũng cảm nhận sự đau đớn. Hiệu ứng đặc sắc đến thế mà không cần kỹ xảo thì hỏi sao không “phê” cho được.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ttldh_4.jpg',
                    'caption' => 'Doãn Quốc Đam hoá thân trùm giang hồ Cường Liều đầy gai góc và ngông nghênh'
                ],
                [
                    'type' => 'text',
                    'content' => 'Phần diễn thì “nam thần kinh dị” Quang Tuấn thật sự gây bất ngờ bởi phần trình diễn võ nghệ của anh rất bài bản. Tinh thần chuyên nghiệp, luôn hết mình trong từng vai diễn chính là chìa khóa đem lại sự thành công cho Quang Tuấn và lần này anh vẫn giữ vững phong độ tuyệt vời. Kế đến phải chúc mừng cho Ma Ran Đô với nỗ lực không ngừng cuối cùng đã hái được quả ngọt trong sự nghiệp. Sau lần hóa thân thành chàng cảnh vệ quả cảm trong Tử Chiến Trên Không, Ma Ran Đô cho thấy anh có thể biến hóa linh hoạt với nhiều dạng vai khác nhau. Từ “tay chơi” thiếu gia cho tới “dân chơi” phá hoại thì đều làm tốt yêu cầu được giao. “Khứa tóc dài” Minh Hoàng và Nguyên Thảo đảm nhận nhiệm vụ “cây hài” nhưng cũng đầy nghĩa khí khi bạn bè gặp hoạn nạn. Cả hai là nhân tố góp phần đưa chuyến hành trình Truy Tìm Long Diên Hương đa sắc thái hơn. Ở phía phản diện, “tắc kè hoa” Doãn Quốc Đam xuất hiện đầy gai góc, vẻ ngông nghênh cùng chất du đãng chuẩn lưu manh khiến mỗi khung hình có sự hiện diện của anh đều toát ra áp lực đủ sức át vía bất kỳ ai. Tuy vẫn còn vài điểm yếu ở khâu kịch bản nhưng Truy Tìm Long Diên Hương về tổng thể vẫn là một sự tiến bộ đáng ghi nhận.'
                ]
            ]
        ],
        [
            'title' => 'Vùng Đất Quỷ Dữ: Vừa Hài Hước, Vừa Kinh Dị',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/review_vdqd_1.jpg',
            'excerpt' => 'Không còn sáng tạo ra một nhân vật chính có siêu sức mạnh như 6 phần phim trước đây, Resident Evil/ Vùng Đất Quỷ Dữ (2026) ném cho khán giả một anh chàng shipper tên Bryan, tính tình cà chớn...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => 'Không còn sáng tạo ra một nhân vật chính có siêu sức mạnh như 6 phần phim trước đây, Resident Evil/ Vùng Đất Quỷ Dữ (2026) ném cho khán giả một anh chàng shipper tên Bryan, tính tình cà chớn với từ “F*ck” luôn nằm trên môi. Anh nhận một cuốc giao hàng ngoài giờ bởi một bác sĩ tại một bệnh viện, nhiệm vụ của anh là giao một món hàng có vẻ như là nội tạng hay cái gì đó rất quan trọng đến tập đoàn Umbrela tại thành phố Raccoon. Tuy nhiên, dường như thành phố anh đi tới đang ẩn chứa một bí mật rất ghê rợn. Dù nhận được yêu cầu từ cô bạn gái đang mang bầu là trở về để giải quyết vấn đề, anh vẫn lựa chọn hoàn thành nhiệm vụ để trốn tránh và đây là quyết định sẽ khiến anh hối hận về sau. Có thể nói, đây là phần phim chiếu rạp khác với bản game nhất từ trước đến nay, không có một anh hùng nào xuất hiện trong phim. Ngoài sự xuất hiện của Raccoon city và tập đoàn Umbrella đặc trưng của Resident Evil, phim gần như hoàn toàn không khác gì một tác phẩm thuần kinh dị. Chính vì thế, mảng hành động từng làm nên tên tuổi của Resident Evil từ những phần đầu tiên sẽ không được xuất hiện. Dẫu vậy, bộ phim hay lại mang đến một góc nhìn hoàn toàn mới.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_vdqd_2.jpg',
                    'caption' => 'Chàng shipper Bryan đối mặt với hiểm họa khôn lường tại thành phố Raccoon'
                ],
                [
                    'type' => 'text',
                    'content' => 'Nhân vật chính Bryan có thể xem là một npc đặc biệt hơn các npc khác để giới thiệu toàn bộ thế giới và những gì đang diễn ra. Resident Evil lần này có thể là màn giới thiệu để mở ra một thế giới hoàn toàn thú vị. Dù được đầu tư và bám sát vào các phần game, 6 phần phim chiếu rạp trước đây của đả nữ Milla Jovovich lại không được đánh giá cao về mặt chuyên môn. Cũng giống như Bryan, Alice cũng là một nhân vật mới không hề có trong nguyên tác các bản game, cô được nhân bản để phục vụ mưu đồ của Umbrella và sau này cùng với Red Queen chống chọi lại công ty độc ác suốt nhiều phần. Umbrella được hiện lên trong phần reboot lần này có hơi khác biệt, vẫn là tập đoàn công nghệ hàng đầu nước Mỹ và vẫn là tác nhân chính gây nên thảm họa tại thành phố Raccoon. Song, các thí nghiệm hay hành động của những nhân vật nhà khoa học trong Resident Evil đang cố gắng để khắc phục hậu quả mình gây ra. Có thể đây chỉ là phần mở đầu và mọi bí mật đều đang là ẩn số, việc giới thiệu tập đoàn cho những khán giả chưa hề biết qua game hay các phần phim mới trước đây có thể là đòn đánh lạc hướng và mở ra những câu chuyện bất ngờ hơn trong các phần tiếp theo.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_vdqd_3.jpg',
                    'caption' => 'Những thảm họa sinh học kinh hoàng tràn ngập khắp nơi'
                ],
                [
                    'type' => 'text',
                    'content' => 'Nói đến tập đoàn Umbrella mà không nói đến T-virus sẽ là một thiếu xót rất lớn. Resident Evil không nêu rõ nguồn gốc của virus, cũng không đề cập đến nó là T-virus, đây chỉ đơn giản là một thảm họa sinh học ảnh hưởng đến toàn thành phố. Thế nhưng, điểm khác biệt nằm ở việc, những con quái vật vô cùng mạnh mẽ tưởng chừng như chỉ xuất hiện khi được thí nghiệm ở các phần game thì với Vùng Đất Quỷ Dữ (2026) lại xuất hiện nhan nhản. Con quái vật đầu tiên nhân vật chính đụng độ có phần khá giống với Queen Leech, lúc đầu thì hiền lành, nhưng một khi xâm chiếm não bộ, con quái vật trở nên vô cùng hung hãn và nhắm mục tiêu vào con mồi. Ngoài ra, phim mới cũng đưa ra một số con quái khiến những fan lâu năm của chuỗi cảm thấy thích thú như: Cerberus, Baby, Whopper, Chunk… Sau thành công của 2 bộ phim chiếu rạp gây ám ảnh Barbarian và Weapons, đạo diễn Zach Cregger trở lại với phần reboot của chuỗi phim lần này. Nỗi sợ của 2 bộ phim trước đây được ông nhân lên gấp bội trong Resident Evil. Không phải là những màn jumpscare vô thưởng vô phạt, hù dọa trong phim thực sự khiến khán giả sợ và bổ trợ rất nhiều vào cảm giác của khán giả. Hình ảnh máu me cùng hàng loạt tình tiết ghê rợn thực sự đã khiến không ít người xem phải nhăn mặt khi thưởng thức tác phẩm. Dù có nguồn gốc là hành động nhưng Zach đã thành công tạo nên một thế giới vô cùng đáng sợ tràn ngập sự kinh dị. Tác phẩm sẽ là tiền đề vững chắc cho những hậu truyện trong tương lai.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_vdqd_4.jpg',
                    'caption' => 'Austin Abrams có màn thể hiện vừa sợ hãi vừa hài hước rất duyên dáng'
                ],
                [
                    'type' => 'text',
                    'content' => 'Lần thứ 2 hợp tác cùng đạo diễn Zach, Austin Abrams thật sự phù hợp với vai diễn Bryan. Nhân vật chính của Resident Evil có đôi chỗ ngờ nghệch và hành động có phần khá đần độn nhưng nếu đặt bản thân vào khoảnh khắc đó, chắc cũng không ít người có hành động tương tự. Austin đã hoàn toàn khiến khán giả phải đồng cảm với mọi cử chỉ và hành động của nhân vật. Chưa kể, anh còn có một số màn thể hiện khá hài hước để cân bằng lại độ kinh dị của phim hay. Đây chắc hẳn sẽ là vai diễn đáng nhớ của chàng diễn viên trẻ, và hi vọng anh vẫn có thể trở lại trong những phần tiếp theo. Dù có nhiều điểm tốt và được đánh giá cao về phần chuyên môn, Resident Evil lại có một điểm yếu khá rõ là phim quá ngắn cùng cái kết có phần lấp lửng. Việc dừng đột ngột khiến không ít khán giả cảm thấy hụt hẫng thế nhưng đây mới chỉ là phần đầu của loạt phim, con dao hai lưỡi này cũng có điểm lợi thế là khiến những ai đã thực sự chìm đắm trong thế giới của Vùng Đất Quỷ Dữ sẽ rất ngóng chờ các phần tiếp theo.'
                ]
            ]
        ],
        [
            'title' => 'Thám Tử Lừng Danh Conan Thiên Thần Sa Ngã Trên Xa Lộ: Fast & Furious Phiên Bản Hoạt Hình',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/review_conan_1.jpg',
            'excerpt' => 'Thám Tử Lừng Danh Conan: Thiên Thần Sa Ngã Trên Xa Lộ thật sự là một Tokyo Drift bản hoạt hình! Nếu thích phá án, bạn sẽ hơi hụt hẫng vì Conan Movie 29 không hề suy luận nhiều.',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => 'Thám Tử Lừng Danh Conan: Thiên Thần Sa Ngã Trên Xa Lộ thật sự là một Tokyo Drift bản hoạt hình! Nếu thích phá án, bạn sẽ hơi hụt hẫng vì Conan Movie 29 không hề suy luận nhiều. Thế nhưng, nếu là fan các màn đua tốc độ chẳng quan tâm định luật vật lý đã quá nổi tiếng trong Conan, bạn ắt hẳn thích mê phim chiếu rạp thứ 29 bởi hàng loạt pha hành động phóng xe thót tim ngang ngửa Fast & Furious.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_conan_2.jpg',
                    'caption' => 'Conan cùng bác Agasa, Haibara và nhóm thám tử nhí vô tình chạm trán chiếc motor đen bí ẩn'
                ],
                [
                    'type' => 'text',
                    'content' => 'Nào chỉ một, Conan lần này phải giải quyết tận ba vụ án đầy cam go. Khi tới Kanagawa tham dự triển lãm motor, Conan, cha con ông Mori và Sera bất ngờ chạm trán quái xế toàn thân màu đen. Chiếc motor đen quá nhanh và liều lĩnh, ngay cả thiên thần gió sở cảnh sát Kanagawa - Hagiwara Chihaya cũng khó lòng đuổi kịp. Thật tình cờ, vào đêm hôm trước, bác Agasa, Haibara và nhóm thám tử nhí vô tình nhìn thấy chiếc motor đen cùng tài xế không đầu chạy giữa núi rừng.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_conan_3.jpg',
                    'caption' => 'Thiên thần gió Hagiwara Chihaya với khí chất xinh đẹp, bản lĩnh và hút fan'
                ],
                [
                    'type' => 'text',
                    'content' => 'Detective Conan: Fallen Angel Of The Highway là lần đầu nữ thần với khuôn mặt gây thương nhớ xuất hiện trên màn ảnh rộng. Hagiwara Chihaya – ra mắt các fan manga Thám Tử Lừng Danh Conan ở chap 1037, tưởng người lạ nhưng hóa ra lại là người quen. Cô là chị ruột Hagiwara Kenji – người đã khi sinh ở vụ nổ bom bảy năm trước, là “crush” của Matsuda Jinpei – anh chồng đoản mệnh của hội chị em mê Conan dù chỉ “lên sóng” ngắn ngủi và hi sinh từ ba năm trước. Cả hai đều là thành viên nhóm F5 học viện cảnh sát cùng Date Wataru, Morofushi Hiromitsu và Furuya Rei hay còn gọi là Amuro Toru – bí danh Bourbon. Chưa biết cô đóng vai trò gì ở trận chiến cuối cùng với tổ chức áo đen hay không nhưng rõ ràng việc sở hữu thân thế liên quan đến nhiều cái tên chủ chốt như thế, Chihaya sẽ là cái tên quan trọng về sau. Vậy nên, đâu có gì ngạc nhiên khi chỉ góp mặt chưa bao lâu, nữ thần Chihaya đã được lăng xê để trở thành trung tâm một bộ phim điện ảnh! Chọn vai chính là thiên thần gió, nhà sản xuất phim điện ảnh Thám Tử Lừng Danh Conan quyết tâm tận dụng triệt để!  Thế là, khán giả được thưởng thức các màn đua tốc độ đỉnh cao tưởng chừng chỉ tồn tại ở loạt phim “gia đình” Fast & Furious. Những pha phi xe máy của Hattori Heiji ở phim chiếu rạp thứ 21 -  The Crimson Love Letter/ Bản Tình Ca Màu Đỏ Thẫm hay hàng tá màn lái xe cự phách do chàng công an Furuya Rei thể hiện cũng phải chào thua thiên thần gió. Cô chạy tốc độ trên thành xa lộ, phi motor từ đường này nhảy sang đường kia, đua xe từ đường trình diễn tới đường đèo nguy hiểm và cuối cùng là màn phi xe gây chấn động – chắc chắn là sốc top đầu trong tất cả phim chiếu rạp Conan từ trước đến nay. Mái tóc dài óng ả, khuôn mặt xinh đẹp, khí chất vừa quyến rũ chẳng kém Vermouth lại hài hước không thua gì cô giáo Jodie lúc vừa xuất hiện, Chihaya chắc chắn sẽ là cây hút fan mới cho Thám Tử Lừng Danh Conan.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_conan_4.jpg',
                    'caption' => 'Thanh tra Jugo và Chihaya – cặp đôi mới đầy thú vị của lực lượng cảnh sát'
                ],
                [
                    'type' => 'text',
                    'content' => 'Cùng “debut” với Chihaya là Jugo – anh thanh tra tếu táo dễ ngượng ngùng. Jugo thích Chihaya thấy rõ nhưng luôn bối rối chối bỏ. Sau khi “đôi uyên ương sở cảnh sát Tokyo” Takagi – Sato thành cặp, “đôi tình nhân sở cảnh sát Nagano” Kansuke – Yui “tình trong như đã mặt ngoài còn e” thì Jugo – Chihaya sẽ là nhân tố mới giúp tuyến tình cảm của các nhân viên cảnh sát thêm đa dạng.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_conan_5.jpg',
                    'caption' => 'Conan căng thẳng suy luận để tìm ra chân tướng vụ án'
                ],
                [
                    'type' => 'text',
                    'content' => 'Dĩ nhiên, Chihaya thu hút đến đâu, Jugo mang lại nét mới mẻ thế nào cũng không thể lấn át được hào quang nhân vật chính mãi mãi thuộc về thám tử nhí lớp 1B Edogawa Conan. Ngoài những màn phi ván trượt quen thuộc, Conan còn phô diễn kĩ năng gỡ bom và lái máy bay. Thêm nữa, khi cô nàng thám tử Sera thì bận rộn với một mối quan tâm riêng, nhóc 6 tuổi còn gánh team hoàn toàn ở những màn suy luận. Bởi lẽ, lần này chẳng có “não to” nào như Akai, Amuro, “Khổng Minh” Morofushi hay Haneda Shukichi… xuất hiện. Đặc biệt hơn, nhờ sự tin tưởng tuyệt đối mà Chihaya dành cho Conan, cậu bé chưa “tặng” cho “bố vợ tương lai” Mori Kogoro và cô bạn tiểu thư Sonoko cây kim nào. Cũng như những phim chiếu rạp vài năm gần đây, Detective Conan: Fallen Angel Of The Highway không bắt khán giả suy luận quá nhiều. Thông qua nét mặt Conan và những tình tiết cài cắm vô cùng đơn giản, chẳng cần là fan ruột đã xem hết 107 tập truyện và 28 phim chiếu rạp, bạn cũng có thể dễ dàng đoán ra hung thủ. Bù lại, Thám Tử Lừng Danh Conan: Thiên Thần Sa Ngã Trên Xa Lộ vẫn chừa lại cú twist cuối cùng khiến gây bất ngờ. Thêm nữa, với những fan Matsuda và Kenji, hồi ức về hai chàng cảnh sát mẫn cán, tài năng nhưng vắn số này cũng đủ làm chúng ta thổn thức. Cuối cùng, đừng quên rằng, hãy ở tới phút chót dù tiếng nhạc kết thúc đã vang lên, nhất là nếu bạn vô cùng yêu thích cặp đôi ShinRan. Khoảnh khắc dễ thương lúc cuối của Ran và đoạn phim dự báo phim mới năm sau dành cho cặp đôi gà bông này sẽ là phần thưởng xứng đáng cho những người hâm mộ chịu khó ngồi xem đến cuối cùng.'
                ]
            ]
        ],
        [
            'title' => 'Chị Chị Em Em 3: Drama tình ái chồng chéo “khó đỡ”',
            'genre' => 'Tình Cảm',
            'thumb' => 'assets/review_ccee3_1.jpg',
            'excerpt' => 'Lấy bối cảnh vùng Kinh Bắc xưa, Chị Chị Em Em 3 xoay quanh Thị Mầu (Kỳ Duyên), một tiểu thư xinh đẹp, giàu có đang chuẩn bị kết hôn với Văn Tài (Quốc Anh)...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => 'Lấy bối cảnh vùng Kinh Bắc xưa, Chị Chị Em Em 3 xoay quanh Thị Mầu (Kỳ Duyên), một tiểu thư xinh đẹp, giàu có đang chuẩn bị kết hôn với Văn Tài (Quốc Anh). Tuy nhiên, cuộc hôn nhân tưởng chừng viên mãn lại dần xuất hiện những ẩn khuất khi Thị Nương (Chi Pu), người có tình cảm với Tài, liên tục ghen tuông.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ccee3_2.jpg',
                    'caption' => 'Bối cảnh vùng Kinh Bắc xưa được dàn dựng thơ mộng và quy mô'
                ],
                [
                    'type' => 'text',
                    'content' => 'Mọi chuyện càng trở nên phức tạp với sự trở về của Thị Liễu (Ninh Dương Lan Ngọc), người quen thuở nhỏ với Tài nhưng lại bị bán vào sòng bài và phải làm vợ Văn Cường (Steven Nguyễn). Những mối quan hệ trong quá khứ dần được khơi lại, kéo theo hàng loạt bí mật, lừa dối và bi kịch hôn nhân. Vẫn giữ đúng hướng đi của thương hiệu Chị Chị Em Em, phần ba tiếp tục khai thác những drama tình ái chồng chéo. Lần này, quy mô được nâng cấp thành câu chuyện xoay quanh năm con người trong bối cảnh miền Bắc xưa. Một đề tài không mới nhưng vẫn rất màu mỡ để khai thác, nhất là khi đặt trong xã hội còn nhiều ràng buộc về lễ giáo, danh phận và hôn nhân.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ccee3_3.jpg',
                    'caption' => 'Dàn diễn viên diện trang phục truyền thống chỉn chu và bắt mắt'
                ],
                [
                    'type' => 'text',
                    'content' => 'Có điều, dường như biên kịch đã quá hào hứng với mớ chất liệu này nên vẽ vời đến mức không thể kiểm soát nổi câu chuyện. Tình yêu giữa Tài và Liễu, Mầu, Nương, cùng những rắc rối trong gia đình Tài cứ liên tục được cài cắm mà thiếu sự dẫn dắt cần thiết. Người xem cứ thế phải tiếp nhận hàng loạt tình tiết mới, dù chưa kịp hiểu chuyện gì đang xảy ra. Drama thì có thừa, nhưng để khán giả thực sự nhập cuộc lại là chuyện khác. Điểm cộng hiếm hoi của Chị Chị Em Em 3 nằm ở phần nhìn. Bối cảnh miền Bắc xưa được dàn dựng tương đối nịnh mắt, đặc biệt là phục trang được đầu tư chỉn chu, góp phần tạo nên diện mạo khá bắt mắt cho bộ phim. Dàn diễn viên cũng toàn những gương mặt sáng màn ảnh, từ Kỳ Duyên, Chi Pu đến Lan Ngọc, Quốc Anh hay Steven Nguyễn.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ccee3_4.jpg',
                    'caption' => 'Những màn múa dân gian nón quai thao đậm đà màu sắc văn hóa'
                ],
                [
                    'type' => 'text',
                    'content' => 'Thế nhưng, phim có đẹp cũng chẳng thể khỏa lấp một kịch bản thiếu logic đến nực cười. Tình tiết phim vô cùng chắp vá, cảm giác như biên kịch nghĩ đến đâu viết đến đó, sau đó cố gắng nối tất cả lại thành một câu chuyện hoàn chỉnh. Cảnh phim bị cắt ghép khá vô tội vạ, khúc này chọt sang khúc kia, thiếu những nhịp chuyển cảnh tự nhiên để người xem có thể hình dung và làm quen với nhân vật. Càng về sau, câu chuyện càng trở thành một mớ bòng bong mà chính bộ phim cũng chẳng biết cách gỡ rối thế nào.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ccee3_5.jpg',
                    'caption' => 'Ninh Dương Lan Ngọc ghi điểm nhờ diễn xuất giàu cảm xúc'
                ],
                [
                    'type' => 'text',
                    'content' => "Phải công nhận Chị Chị Em Em 3 sở hữu dàn diễn viên có lợi thế rất lớn về mặt nhan sắc. Steven Nguyễn, Ninh Dương Lan Ngọc, Quốc Anh, Chi Pu và Kỳ Duyên đều là những gương mặt có sức hút riêng. Tuy nhiên, diễn xuất lại không hoàn toàn tỷ lệ thuận với nhan sắc.\n\nSteven Nguyễn và Ninh Dương Lan Ngọc có lẽ là hai cái tên nổi bật nhất về diễn xuất. Đặc biệt, phân đoạn bùng nổ giữa Liễu và Cường là một trong những khoảnh khắc hiếm hoi thực sự tạo được cảm xúc. Cả hai có sự kết nối tốt, thể hiện được những tổn thương và giằng xé trong mối quan hệ vợ chồng đầy bất ổn. Quốc Anh thì không quá nổi bật. Chi Pu diễn xuất tạm ổn, tuy nhiên nhân vật Nương lại nhạt nhẽo, khiến những phân đoạn tình cảm với Tài đôi lúc trở nên vô duyên và khó cảm. Riêng Kỳ Duyên thì thực sự là một dấu hỏi lớn. Giọng thoại chói tai, cách nhấn nhá thiếu tự nhiên khiến nhân vật Thị Mầu chưa đủ sức nặng. Chưa kể, thoại phim nhiều đoạn vô tri, sến súa đến mức dễ trở thành chất liệu viral vì... buồn cười."
                ]
            ]
        ],
        [
            'title' => 'Godzilla Trừ Không: Bom tấn quái vật của năm',
            'genre' => 'Hành Động',
            'thumb' => 'assets/review_gzk_1.jpg',
            'excerpt' => 'Bộ phim lấy bối cảnh 2 năm sau sự kiện trong Godzilla Minus One, sau khi quái vật đã bị phi công Shikishima Koichi hạ gục và chìm xuống đáy biển tại vịnh Sagami...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => 'Bộ phim lấy bối cảnh 2 năm sau sự kiện trong Godzilla Minus One, sau khi quái vật đã bị phi công Shikishima Koichi (Kamiki Ryunosuke) hạ gục và chìm xuống đáy biển tại vịnh Sagami. Sau đó, đoạn kết với những chi tiết nhỏ được cài cắm qua vết đen trên cổ Noriko (Hamabe Minami) cũng như những mảng thịt của Godzilla dần tái sinh dưới đáy biển đã dẫn trực tiếp đến sự trở lại của God trong phần phim Godzilla Trừ Không.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_gzk_2.jpg',
                    'caption' => 'Phi công Shikishima Koichi tiếp tục đối mặt với nỗi ám ảnh quái vật khổng lồ'
                ],
                [
                    'type' => 'text',
                    'content' => "Nước Nhật năm 1949 lại phải đối diện với một mối nguy hại khác từ những quái vật khổng lồ, lần này một con rồng bay được gọi tên là Ghidorah đã xuất hiện và tàn phá khắp nơi với sức mạnh kinh hoàng không kém gì Godzilla. Cụm từ Zero trong tên phim vốn đã được cộng đồng fan đồn đoán cho sự xuất hiện của Ghidorah hay Monster Zero dù Toho đã cố tình giấu khá kỹ hình ảnh của con rồng này trong toàn bộ các trailer.\n\nVới kinh nghiệm từng có trong trận chiến với Godzilla, nhóm của Giáo sư Noda Kenji (Yoshioka Hidetaka) lại một lần nữa bước vào cuộc chiến với hiểm họa lớn này. So với lần trước, họ đã có sự chủ động hơn hẳn cộng thêm sự hậu thuẫn của người Mỹ, họ đã đi săn Ghidorah bằng chiến dịch Narukami. Tuy nhiên, sức mạnh của King Ghidorah là rất khủng khiếp và loài người lần đầu tiên phải tìm cách cho Godzilla sắp tái sinh tấn công con rồng này."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_gzk_3.png',
                    'caption' => 'Đại chiến hủy diệt giữa Godzilla và rồng ba đầu King Ghidorah'
                ],
                [
                    'type' => 'text',
                    'content' => 'Đại chiến quái vật mãn nhãn, xứng đáng với trải nghiệm IMAX. Là một bộ phim quái vật thuần túy Made in Japan, Toho và ekip quả nhiên biết cách khai thác hai đứa con cưng của mình. Từ tạo hình, tiếng gầm thét cho đến những chuyển động, tư thế khạc tia năng lượng của các quái vật đều hết sức chỉn chu và tuyệt vời dưới công nghệ IMAX.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_gzk_4.png',
                    'caption' => 'Tuyến nhân vật con người và các nhà khoa học mang đến chiều sâu cho tác phẩm'
                ],
                [
                    'type' => 'text',
                    'content' => 'Không chỉ có quái vật, câu chuyện con người vẫn là điểm sáng. Ngoài ra, tuyến truyện cho con người có thể nói cũng là một điểm cộng lớn cho Godzilla Trừ Không. Phần lớn dàn diễn viên cũ trong phần Minus One đều trở lại và được bổ sung thêm hai nhân vật cũng khá quan trọng là Giáo sư sinh học Murakami Kanji (Tanaka Min) và Bác sĩ Ogata (Kunimura Jun). Đây là tuyến nhân vật lí giải trực tiếp cho sự trở lại của Godzilla cũng như phát triển những góc nhìn của con người về những quái vật khổng lồ.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_gzk_5.png',
                    'caption' => 'Godzilla tái xuất với sức mạnh nguyên tử hủy diệt'
                ],
                [
                    'type' => 'text',
                    'content' => 'Godzilla nguyên bản được tạo ra nhưng một sự ẩn dụ sâu sắc của người Nhật về bom hạt nhân và thảm họa phóng xạ. Trong Godzilla Trừ Không, họ cũng không ngại châm biến người Mỹ khi luôn là thế lực đứng sau những thảm họa này và tìm cách thao tác các quái vật như những cỗ máy chiến tranh có sức mạnh hủy diệt, dù kể cả bản thân họ cũng không hiểu rõ hậu quả nếu mọi chuyện vượt khỏi tầm kiểm soát. Bộ phim khắc họa sâu sắc được góc nhìn của nhiều thế hệ người Nhật về hậu quả của chiến tranh, về thảm họa Godzilla hay sự nhỏ bé của con người trước những hiểm họa này. Với trung tâm là gia đình của Shikishima và Noriko cùng với con gái nhỏ Akiko của họ, bộ phim lần lượt dẫn dắt qua nhiều góc nhìn từ những nhà khoa học như Noda, Murakami hay nhà khí tượng học Aoyama đến quân nhân như phi công Shikishima, thuyền trưởng Hotta hay kể cả những người rất bình thường như Noriko và kể cả những đứa trẻ mồ côi qua thảm họa Godzilla.'
                ]
            ]
        ],
        [
            'title' => 'Bò Sữa Bay: Phim điện ảnh không giống ai của những người trẻ',
            'genre' => 'Tình Cảm',
            'thumb' => 'assets/review_bsb_1.png',
            'excerpt' => 'Vào thập niên 90, lớp dân cư mới đổ về Mộc Châu xây dựng vùng kinh tế mới. Tại đây, một nông trường bò sữa đang phát triển công thức sữa đặc biệt...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Vào thập niên 90, lớp dân cư mới đổ về Mộc Châu xây dựng vùng kinh tế mới. Tại đây, một nông trường bò sữa đang phát triển công thức sữa đặc biệt, có khả năng chữa lành vết thương, giảm cân, làm trẻ hóa, hứa hẹn mang đến nguồn lợi nhuận khổng lồ.\n\nTrâu (Nguyễn Hùng) là một anh công nhân nông trường nghèo, sống cùng mẹ và ba cậu em trai. Cho đến một ngày anh được Phó giám đốc Văn (Lãnh Thanh) mời gọi, tham gia vào một kế hoạch đặc biệt có thể giúp gia đình anh thoát nghèo và có tương lại xán lạn hơn."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_bsb_2.png',
                    'caption' => 'Những người trẻ trên vùng đất nông trường Mộc Châu khởi nghiệp đầy trăn trở'
                ],
                [
                    'type' => 'text',
                    'content' => "Trâu được chỉ đạo là phải đánh cắp công thức sữa bí mật mà San (Ngọc Xuân) – con gái Giám đốc nông trường đang phát triển. Ban đầu, Trâu tiếp cận San vì mục đích này, nhưng càng làm việc, tiếp xúc với cô, anh lại phải lòng cô lúc nào mà không hay.\n\nNhưng San đã có hôn phu là Quân (Võ Điền Gia Huy), còn Trâu cũng được một cô gái là Mai (Tiểu Vy) thầm tương tư. Mọi thứ ngày càng phức tạp, khiến Trâu bối rối hơn anh nhận được một thông tin “động trời” về tương lai của nông trường, và cả cậu em trai của mình. Đứng trước việc lựa chọn giữa gia đình và tình yêu, liệu Trâu sẽ có quyết định như thế nào?"
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_bsb_3.jpg',
                    'caption' => 'San (Ngọc Xuân) trong trẻo và rạng rỡ giữa khung cảnh đồi chè thơ mộng'
                ],
                [
                    'type' => 'text',
                    'content' => "Người dân đến vùng kinh tế mới khai hoang, mang theo giấc mơ đổi đời. Dù đã đi đến một vùng đất mới, dường như người ta vẫn không thể thoát khỏi cái vòng luẩn quẩn của đói nghèo, lạc hậu, thất học.\n\nTrâu – nam chính của phim chính là hiện thân rõ nhất của điều này. Anh luôn chăm chỉ, cố gắng, yêu thương gia đình, lại có tài sửa chữa máy móc. Nhưng để gia đình của mình có cuộc sống tốt hơn, anh chỉ có thể chọn lựa một giải pháp hết sức cực đoan."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_bsb_4.jpg',
                    'caption' => 'Phó giám đốc Văn (Lãnh Thanh) cùng ban lãnh đạo nông trường'
                ],
                [
                    'type' => 'text',
                    'content' => "Thậm chí cả Phó giám đốc Văn – người thoạt nhìn như một phản diện của phim, gây ra không ít sóng gió cho mối quan hệ của các nhân vật chính. Cái kế hoạch do chính anh lập ra là đúng hay sai, vẫn còn nhiều điều đáng để bàn luận.\n\nTất nhiên chuyện tình tay tư phức tạp của Bò Sữa Bay vẫn mang đến nét dịu dàng, làm mềm đi cho phần thông điệp nghiêm túc của phim. Đó là câu chuyện tình của Trâu – San, là hành trình hài hước tạo ra công thức sữa thần kỳ của cả hai, và đặc biệt là những tình huống phát sinh từ hai “trái tim bên lề” Quân và Mai"
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_bsb_5.png',
                    'caption' => 'Khoảnh khắc lãng mạn bình yên giữa thiên nhiên bao la'
                ],
                [
                    'type' => 'text',
                    'content' => 'Nguyễn Hùng và Ngọc Xuân vừa vặn với vai nam nữ chính. Tiếc là chemistry của cả hai chưa đủ mạnh, khiến cho chuyện tình của cặp đôi chính Trâu – San có phần kém thuyết phục.'
                ]
            ]
        ],
        [
            'title' => 'Clayface - Không có anh hùng, ác nhân lên làm vua',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/review_cf_1.jpg',
            'excerpt' => 'Lấy bối cảnh ở Gotham, một đô thị tăm tối đầy rẫy tội lỗi, Clayface là nhân vật có khả năng biến hình, dị dạng và bất ổn, lựa chọn chất kinh dị hình thể là một lựa chọn tự nhiên nhất...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Lấy bối cảnh ở Gotham, một đô thị tăm tối đầy rẫy tội lỗi, Clayface là nhân vật có khả năng biến hình, dị dạng và bất ổn, lựa chọn chất kinh dị hình thể là một lựa chọn tự nhiên nhất và không cần bàn cãi phù hợp nhất đối với bộ phim này.\n\nVấn đề là làm thế nào để diễn giải nó theo cách ấn tượng nhất. Đạo diễn James Watkins lẫn bộ đôi biên kịch Mike Flanagan và Hossein Amini là những người nhận thử thách. Nhưng mọi thứ được họ tính toán kỹ hơn nữa."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_cf_2.png',
                    'caption' => 'Khai thác chất kinh dị hình thể rùng rợn và căng thẳng'
                ],
                [
                    'type' => 'text',
                    'content' => "Dù James Gunn đã xác nhận bộ phim diễn ra trong vũ trụ DCU, những bộ não đứng sau phim đã có câu trả lời cho riêng mình. Muốn Clayface hấp dẫn, nó chỉ có thể là một bộ phim thu nhỏ và tập trung, kết hợp với chất kinh dị làm tăng sức hút.\n\nKhông có anh hùng, ác nhân lên làm vua là mô tả ngắn gọn nhất bộ phim này. Không như Morbius, Watkins không biến nhân vật chính của mình thành một phản anh hùng bất đắc dĩ. Trái lại, ông và Flanagan mô tả sự sụp đổ từ từ của một người tốt trong tận cùng đau khổ không một chút nhân nhượng."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_cf_3.jpg',
                    'caption' => 'Sự biến dạng và sụp đổ thể xác đau đớn'
                ],
                [
                    'type' => 'text',
                    'content' => 'Chính quyết định ấy đã cứu bộ phim này khỏi số phận làm một cái tên tầm thường. Khán giả thì không có gì để phàn nàn trước phong cách kinh dị hình thể vừa hồi hộp, vừa kinh tởm rồi xuýt xoa trước những lúc phim trở nên căng thẳng đến kịch tính.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_cf_4.png',
                    'caption' => 'Màn trình diễn thăng hoa và đầy ám ảnh của Jack Lowden'
                ],
                [
                    'type' => 'text',
                    'content' => 'Và cuối cùng là ông khiến chúng ta lặng người trước màn sụp đổ hoàn toàn của một nhân vật chính Clayface được chắp bút xuất sắc và một màn trình diễn có thể nói là thăng hoa của Jack Lowden. Thay vì làm người xem thỏa mãn như nỗ lực thông thường của các phim siêu anh hùng, đoạn kết lại để lại một sự cay đắng khi biết một con người tốt đẹp đã hoàn toàn biến mất, nhường chỗ cho con quái vật Clayface đã trỗi dậy. Trong một bộ phim chỉ toàn những kẻ xấu xa, ác nhân của phim đã tỏa sáng.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_cf_5.png',
                    'caption' => 'Cái kết đen tối khi con quái vật bên trong thức tỉnh'
                ],
                [
                    'type' => 'text',
                    'content' => "Clayface có thể phim máu me chưa đủ điên, hoặc cảnh hãi hùng chưa đủ đô. Cốt truyện cũng không khó đoán.\n\nSong, những điều đó là cái giá phải trả cho một bộ phim tập trung khắc họa sự sụp đổ và tha hóa của một người, thay vì làm những nỗ lực an toàn của nhà Sony - làm phim về ác nhân nhưng chẳng ra dáng ác nhân."
                ]
            ]
        ],
        [
            'title' => 'Thiên Đường Tăm Tối :Ý tưởng hấp dẫn, nhưng câu chuyện chưa tới',
            'genre' => 'Khoa Học Viễn Tưởng',
            'thumb' => 'assets/review_tdtt_1.png',
            'excerpt' => 'Thiên Đường Tăm Tối là phim mới nhất từ “cha đẻ” Train to Busan Yeon Sang Ho, với một chủ đề rất hấp dẫn và gây ra nhiều tranh luận hiện nay – A.I...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Thiên Đường Tăm Tối là phim mới nhất từ “cha đẻ” Train to Busan Yeon Sang Ho, với một chủ đề rất hấp dẫn và gây ra nhiều tranh luận hiện nay – A.I. Người ta dựa vào các hình ảnh, ký ức của các bậc phụ huynh để tạo ra những đứa trẻ thực tế ảo hệt như đứa con đã mất của họ. Thậm chí, cha mẹ còn có thể trò chuyện, tương tác với chúng. Đây hệt như cứu cánh cho cuộc đời của So Young, giúp cô tìm lại được tình mẫu tử tưởng chừng đã mất.\n\nNhưng sau 9 năm, Sun Woo thực sự đã trở về. Giờ đây cậu đã là một thanh niên trưởng thành. Hoàn toàn lạnh lùng, xa cách, và cay nghiệt, không có chút gì giống với Sun Woo bé nhỏ bằng A.I của cô. Khi những bí mật liên quan đến vụ mất tích năm xưa hé lộ, So Young bắt đầu bị cuốn vào một vòng xoáy kinh hoàng."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tdtt_2.jpg',
                    'caption' => 'Ryu So Young tương tác với phiên bản A.I của con trai qua lăng kính công nghệ'
                ],
                [
                    'type' => 'text',
                    'content' => "Kim Hyun Joo là điểm sáng của phim. Yeon Sang Ho lấy ý tưởng làm Thiên Đường Tăm Tối từ chính mẹ ruột của mình. Mẹ của đạo diễn nổi tiếng đã viết một câu chuyện dài ba trang đầy ám ảnh về một con trai và một người mẹ.\n\nYeon Sang Ho đã rất thích câu chuyện này và quyết định mang nó lên phim. Tuy nhiên đạo diễn chỉ lấy ý tưởng từ câu chuyện, về một người mẹ không tìm được cách buông bỏ đứa con đã mất. Ông thêm vào đó yếu tố A.I để phù hợp với thời nay hơn."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tdtt_3.png',
                    'caption' => 'Nỗi đau giằng xé và sự cô đơn cùng cực của người mẹ'
                ],
                [
                    'type' => 'text',
                    'content' => "Tình mẫu tử có thể nói là xương sống của Thiên Đường Tăm Tối. Và nó đã được truyền tải đến khán giả một cách xúc động thông qua diễn xuất tinh tế của nữ diễn viên Kim Hyun Joo. Nhân vật Ryu So Young của Kim Hyun Joo là trung tâm của Thiên Đường Tăm Tối, là người dẫn dắt khán giả đến những tình tiết chính, những cung bậc cảm xúc của phim. Nói cách khác, nếu Kim Hyun Joo diễn không tốt, không làm cho khán giả tin vào nhân vật, phim sẽ thất bại hoàn toàn.\n\nỞ phần đầu Thiên Đường Tăm Tối, Ryu So Young là một người mẹ hoàn toàn sụp đổ vì mất con. Sau đó, cô dần tìm được lẽ sống với đứa trẻ A.I mang hình dáng và tính cách của Sun Woo. Chỉ có điều, cô không thể chạm vào trực tiếp Sun Woo A.I."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tdtt_4.jpg',
                    'caption' => 'Sự đối lập giữa đứa con A.I ngoan ngoãn và thực tế phũ phàng'
                ],
                [
                    'type' => 'text',
                    'content' => "Khi người mẹ Ryu So Young gặp được cậu con trai thật sự mất tích 9 năm, Kim Hyun Joo cũng có cách diễn giải tinh tế với diễn xuất kiềm nén. Đến khi Ryu So Young phát hiện ra sự thật về con trai, người ta không khỏi cảm thương, vỡ òa cảm xúc trước quyết định cuối cùng của cô.\n\nBae Hyun Sung – diễn viên đóng vai cậu con trai Sun Woo thật cũng khá sáng. Ngay từ những khung hình đầu tiên vừa xuất hiện, người ta đã thấy được sự bất ổn, dự cảm không lành về cậu."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tdtt_5.png',
                    'caption' => 'Sun Woo thật trở về với ánh nhìn lạnh lùng đầy u ám'
                ],
                [
                    'type' => 'text',
                    'content' => "Một số tình tiết chưa được giải thích đủ thuyết phục, đặc biệt xoay quanh bí ẩn trong quá khứ của Sun Woo. Yếu tố A.I được đưa vào cũng không được phát triển đến nơi đến chốn. Nhất là về công ty đã tạo ra dự án “Những đứa trẻ thiên đường”.\n\nThiên Đường Tăm Tối có cái tứ rất giống với Black Mirror – series nổi tiếng với những câu chuyện xoay quanh một tương lai u ám của loài người, khi chúng ta quá lạm dụng công nghệ. Tiếc là Thiên Đường Tăm Tối chưa đẩy được phần mặt tối của công nghệ như Black Mirror đã làm được."
                ]
            ]
        ],

        [
            'title' => 'Quỷ Ăn Tạng 4 Hổ Tinh: Phim 18+ nhưng chưa phát huy hết tiềm năng kinh dị',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/review_qat4_1.png',
            'excerpt' => 'Thay vì tiếp tục tập trung vào cuộc chiến của gia đình Yak, Quỷ Ăn Tạng 4: Hổ Tinh đưa câu chuyện trở về thời điểm Yak mới 21 tuổi...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Thay vì tiếp tục tập trung vào cuộc chiến của gia đình Yak, Quỷ Ăn Tạng 4: Hổ Tinh đưa câu chuyện trở về thời điểm Yak mới 21 tuổi. Trong một nhiệm vụ tìm kiếm những người mất tích tại khu rừng Khao Khwang, anh hợp tác với Trung sĩ Paphan, cùng Nam Phet và Thewin bước vào địa bàn đầy nguy hiểm."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_qat4_2.png',
                    'caption' => 'Yak thời trẻ dấn thân vào khu rừng Khao Khwang đầy rẫy hiểm nguy'
                ],
                [
                    'type' => 'text',
                    'content' => "Tại đây, cả nhóm phải đối mặt với Hổ Tinh, một sinh vật siêu nhiên có khả năng biến đổi hình dạng và săn đuổi con người. Khi những hiểm họa liên tiếp xuất hiện, nhiệm vụ ban đầu nhanh chóng trở thành cuộc chiến sinh tồn, nơi khả năng chiến đấu chưa chắc bảo đảm cho bất kỳ ai một con đường sống.\n\nĐiểm đáng chú ý của Quỷ Ăn Tạng 4: Hổ Tinh nằm ở việc thay đổi đối thủ và không gian kinh dị. Hổ Tinh mang đến một mối đe dọa khác với những thế lực ma quỷ quen thuộc, trong khi bối cảnh rừng sâu mở ra nhiều khả năng cho các tình huống sinh tồn."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_qat4_3.jpg',
                    'caption' => 'Những cuộc chạm trán căng thẳng và cuộc chiến sinh tồn nghẹt thở'
                ],
                [
                    'type' => 'text',
                    'content' => "Dẫu vậy, ý tưởng tốt chưa đồng nghĩa với một kịch bản thực sự chặt chẽ. Phim dành nhiều thời lượng cho hành trình đối đầu với sinh vật siêu nhiên, nhưng việc phát triển quan hệ giữa các nhân vật chưa tạo được sức nặng tương xứng. Một số nhân vật có tiềm năng nhưng chưa được khai thác đủ sâu để khiến khán giả thực sự quan tâm đến số phận của họ.\n\nĐây cũng là điểm khiến phần tiền truyện chưa tận dụng trọn vẹn lợi thế của việc kể về Yak thời trẻ. Những thông tin mới giúp mở rộng bối cảnh thương hiệu, nhưng chiều sâu tâm lý và sự kết nối cảm xúc giữa các nhân vật vẫn còn hạn chế."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_qat4_4.png',
                    'caption' => 'Các tuyến nhân vật phụ và bối cảnh xung đột trong căn cứ'
                ],
                [
                    'type' => 'text',
                    'content' => "Trong vai Yak thời trẻ, Nadech Kugimiya tiếp tục mang đến hình ảnh một nhân vật quyết đoán, lì lợm và sẵn sàng đối đầu với hiểm nguy. Sự hiện diện của nam diễn viên giúp các phân đoạn hành động có dấu ấn rõ ràng, đồng thời duy trì sức hút cho nhân vật chủ chốt của loạt phim."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_qat4_5.jpg',
                    'caption' => 'Nadech Kugimiya với tạo hình phong trần và những pha đối đầu ma quái'
                ],
                [
                    'type' => 'text',
                    'content' => "Đáng tiếc, Hổ Tinh chưa thực sự trở thành nỗi ám ảnh tương xứng với ý tưởng ban đầu. Tạo hình và kỹ xảo của sinh vật đôi lúc chưa đủ thuyết phục, khiến cảm giác đáng sợ bị giảm sút. Thay vì liên tục tạo ra sự bất an, những lần xuất hiện của phản diện có lúc thiên về hiệu ứng thị giác hơn là xây dựng nỗi sợ âm thầm.\n\nÂm thanh và nhạc nền cũng chưa phải điểm nhấn nổi bật. Dù hỗ trợ các phân đoạn căng thẳng, chúng chưa tạo được bầu không khí ám ảnh đủ mạnh để khiến khán giả cảm thấy bất an ngay cả khi nguy hiểm chưa xuất hiện."
                ]
            ]
        ],
        [
            'title' => 'Shaun the Sheep Quái Lạ Ghé Nhà: Khi Shaun trở thành nhà khoa học “điên”',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/review_sts_1.png',
            'excerpt' => 'Mọi chuyện trong Shaun the Sheep: Quái Lạ Ghé Nhà bắt đầu từ một sự cố tại trang trại Mossy Bottom. Khi Shaun cùng đàn cừu đang chuẩn bị cho Halloween...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Mọi chuyện trong Shaun the Sheep: Quái Lạ Ghé Nhà bắt đầu từ một sự cố tại trang trại Mossy Bottom. Khi Shaun cùng đàn cừu đang chuẩn bị cho Halloween thì ông chủ hậu đậu lại vô tình phá hỏng vườn bí ngô, khiến công sức chuẩn bị của cả nhóm đổ sông đổ biển.\n\nVới Shaun, ngồi yên chấp nhận thất bại chưa bao giờ là lựa chọn. Chú quyết định tự tìm cách khắc phục bằng một phát minh của riêng mình, thậm chí còn hóa thân thành nhà khoa học “tại gia” để thực hiện kế hoạch."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_sts_2.png',
                    'caption' => 'Những trò quậy phá đáng yêu cùng kế hoạch cứu vãn mùa Halloween'
                ],
                [
                    'type' => 'text',
                    'content' => "Một thí nghiệm tưởng có thể giải quyết rắc rối lại mở đường cho hàng loạt tình huống ngoài dự kiến. Chẳng mấy chốc, ông chủ biến mất, còn một sinh vật khổng lồ, lông lá bắt đầu xuất hiện quanh khu vực Mossingham. Không khí Halloween vốn vui vẻ nhanh chóng chuyển thành câu chuyện bí ẩn, khiến người dân địa phương đứng ngồi không yên.\n\nĐưa yếu tố kinh dị vào một thương hiệu hoạt hình vốn gắn liền với sự đáng yêu là lựa chọn khá thú vị. Shaun the Sheep: Quái Lạ Ghé Nhà mượn những đặc trưng của dòng phim quái vật để tạo ra tình huống hài. Khán giả nhỏ tuổi vẫn có thể theo dõi cuộc phiêu lưu mà không cần phải sợ bầu không khí kinh dị nặng nề."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_sts_3.jpg',
                    'caption' => 'Shaun hóa thân thành nhà khoa học “điên” với những thí nghiệm bất ngờ'
                ],
                [
                    'type' => 'text',
                    'content' => "Vai trò của Shaun không chỉ tiếp tục bày trò mà còn thử sức với hình ảnh nhà khoa học. Shaun vốn thông minh và nhanh trí, nhưng đôi khi chính sự nóng vội lại khiến mọi thứ trở nên rối ren. Việc để chú phải xử lý hậu quả từ phát minh của mình tạo ra một khía cạnh thú vị khi sáng tạo không chỉ là nghĩ ra ý tưởng mới mà còn là biết chịu trách nhiệm với điều mình làm.\n\nYếu tố kinh dị vì thế không chỉ làm mới phần hình ảnh hay bối cảnh. Nó tạo ra một tình huống đủ khác thường để những phẩm chất quen thuộc của Shaun được bộc lộ theo cách mới. Chú vẫn nghịch ngợm, vẫn có những ý tưởng khó đoán, nhưng cuộc phiêu lưu lần này đòi hỏi nhiều hơn sự nhanh nhẹn đơn thuần."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_sts_4.png',
                    'caption' => 'Đàn cừu lạc vào khu rừng rậm rạp và kỳ bí'
                ],
                [
                    'type' => 'text',
                    'content' => "Shaun the Sheep: Quái Lạ Ghé Nhà nhắc người xem nhớ đến sức hấp dẫn của hoạt hình thủ công. Những nhân vật bằng đất sét không sở hữu vẻ ngoài bóng bẩy tuyệt đối, nhưng chính kết cấu bề mặt, dáng đi và biểu cảm có phần “thô sơ” lại tạo nên nét duyên rất riêng.\n\nStop-motion là kỹ thuật đòi hỏi sự kiên nhẫn đáng kể. Để một nhân vật chỉ bước vài bước trên màn ảnh, đội ngũ thực hiện phải điều chỉnh mô hình qua nhiều tư thế, ghi lại từng khung hình rồi kết hợp chúng thành chuyển động liên tục. Khi xem thành phẩm, khán giả có thể chỉ bật cười trong vài giây, nhưng đằng sau khoảnh khắc đó là một quá trình lao động tỉ mỉ."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_sts_5.jpg',
                    'caption' => 'Khu vườn bí ngô và những nét biểu cảm hài hước đặc trưng'
                ],
                [
                    'type' => 'text',
                    'content' => "Bộ phim cũng đặt để nhiều màn châm biếm xã hội ẩn sau những tình huống tấu hài. Chẳng hạn như nhân vật cô gái luôn bận rộn livestream, hay chàng trai cắm mặt vào điện thoại từ khi trời sáng đến tối, chẳng màng mọi hỗn độn xung quanh.\n\nThông điệp môi trường cũng xuất hiện qua những phân cảnh động vật biển chịu ảnh hưởng từ rác thải do con người để lại. Chú rùa mắc vào túi ni lông và chú cá heo bị lưới đánh cá vướng ở đuôi là những chi tiết không cần lời giải thích dài dòng."
                ]
            ]
        ],
        [
            'title' => 'Street Fighter 2026: Đánh đấm xịn, kịch bản kém',
            'genre' => 'Hành Động',
            'thumb' => 'assets/review_sf_1.jpg',
            'excerpt' => 'Phim lấy bối cảnh năm 1993, xoay quanh hai võ sĩ đồng môn là Ryu (Andrew Koji) và Ken Masters (Noah Centineo)...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Phim lấy bối cảnh năm 1993, xoay quanh hai võ sĩ đồng môn là Ryu (Andrew Koji) và Ken Masters (Noah Centineo). Cả hai từng thân thiết như anh em, nhưng xa cách sau một biến cố kinh hoàng trong quá khứ.\n\nMột cô gái bí ẩn tên là Chun-Li (Callina Liang) xuất hiện với lời mời Ryu và Ken tham dự giải đấu World Warrior Tournament, nơi tập hợp những võ sĩ nguy hiểm nhất thế giới. Đây cũng chính là giải đấu đối kháng mà Ryu từng giành chức vô địch trong quá khứ."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_sf_2.jpg',
                    'caption' => 'Chun-Li (Callina Liang) – nhân tố bí ẩn kết nối giải đấu võ thuật khốc liệt'
                ],
                [
                    'type' => 'text',
                    'content' => "Ryu nhanh chóng từ chối lời mời này, nhưng Ken lại chấp nhận tham gia với mong muốn trở thành nhà vô địch. Ryu đánh hơi được bất ổn, nên miễn cưỡng tham gia giải đấu để bảo vệ Ken.\n\nCùng với sự giúp sức của Chun-Li, cả hai khám phá ra âm mưu chết người của Bison (David Dastmalchian) – ông chủ của giải đấu World Warrior Tournament. Đồng thời phải đối diện với những tổn thương trong quá khứ của mình."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_sf_3.jpg',
                    'caption' => 'Dàn võ sĩ biểu tượng hội tụ trong giải đấu sinh tử World Warrior Tournament'
                ],
                [
                    'type' => 'text',
                    'content' => "Street Fighter 2026 có mở đầu khá hứa hẹn với cái vibe thập niên 90 đầy hoài niệm. Phim cũng có xen lẫn các đoạn hoạt hình kể về quá khứ của hai nhân vật chính Ryu và Ken khá hấp dẫn với phần đồ họa dễ làm liên tưởng đến bản game nổi tiếng.\n\nLối hài tưng tửng của đạo diễn Kitao Sakurai khá thú vị ở đoạn đầu phim. Đặc biệt là những pha giao đấu với cường độ dày đặc giữa các nhân vật nổi tiếng trong game. Những pha combat rất đặc trưng của game khi cơ bắp, hành động được đẩy lên mức cực đại."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_sf_4.jpg',
                    'caption' => 'Blanka và những màn phô diễn sức mạnh cơ bắp mãn nhãn'
                ],
                [
                    'type' => 'text',
                    'content' => "Các fan cứng của game sẽ rất hào hứng khi được chứng kiến các pha tái hiện lại các đòn đánh trong game, và rất nhiều Easter egg rải rác. Nhưng có lẽ những ưu điểm đó không đủ khỏa lấp cho những khuyết điểm lớn của bản phim năm 2026."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_sf_5.png',
                    'caption' => 'Những trận chiến khốc liệt nhưng kịch bản thiếu đi chiều sâu cảm xúc'
                ],
                [
                    'type' => 'text',
                    'content' => "Lối hài tưng tửng của đạo diễn Kitao Sakurai tuy khá vui ở phần đầu, nhưng càng về sau càng nhạt nhẽo. Thoại của phim cũng không mấy đặc sắc. Tệ nhất là dàn nhân vật thiếu điểm nhấn, dù đều là các nhân vật biểu tượng của game như Ryu, Ken, Chun-Li, Bison.\n\nMột phim hành động hay thực chất cũng không cần một kịch bản quá phức tạp. Nhưng nó vẫn cần một kịch bản đủ tốt, một mạch truyện chắc chắn để kết nối các trận đấu thành một hành trình có cảm xúc. Nhưng thực tế Street Fighter 2026 đã không làm được điều này."
                ]
            ]
        ],
        [
            'title' => 'Verity Bí Mật Bị Chôn Vùi : Nhiều thứ hấp dẫn nhưng không phải là một phim hay',
            'genre' => 'Tình Cảm',
            'thumb' => 'assets/review_vt_1.jpg',
            'excerpt' => 'Lowen (Dakota Johnson) là một nữ nhà văn đang gặp khó khăn về tài chính. Cô được Jeremy Crawford (Josh Hartnett) thuê viết tiếp loạt tiểu thuyết còn dang dở...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Lowen (Dakota Johnson) là một nữ nhà văn đang gặp khó khăn về tài chính. Cô được Jeremy Crawford (Josh Hartnett) thuê viết tiếp loạt tiểu thuyết còn dang dở của vợ anh, Verity Crawford (Anne Hathaway).\n\nVerity gặp tai nạn giao thông, gần như bị liệt hoàn toàn, mất luôn khả năng nói, phải có người ở bên túc trực chăm sóc. Lowen chuyển đến dinh thự nhà Crawford, lần theo những ghi chú của Verity để hoàn thiện cuốn sách."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_vt_2.jpg',
                    'caption' => 'Verity Crawford (Anne Hathaway) – người phụ nữ tài năng, kiêu sa và đầy bí ẩn'
                ],
                [
                    'type' => 'text',
                    'content' => "Bí Mật Bị Chôn Vùi có những chất liệu hấp dẫn về bí mật gia đình, sự thao túng, dối lừa. Nhất là khi phim hội tụ được ba gương mặt ấn tượng là Anne Hathaway, Dakota Johnson và Josh Hartnett.\n\nThực tế Bí Mật Bị Chôn Vùi có một khởi đầu khá hấp dẫn. Ngay từ đầu phim một tai nạn bất ngờ ập đến, như một dự báo cho hành trình khó lường sắp tới của cô nhà văn Lowen khi bước chân vào dinh thự Crawford."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_vt_3.png',
                    'caption' => 'Tai nạn thảm khốc mở đầu cho những bi kịch dồn dập'
                ],
                [
                    'type' => 'text',
                    'content' => "Anne Hathaway thực sự là điểm sáng của phim, xuất hiện và như muốn nuốt chửng từng khung hình. Người ta dễ bị mê hoặc bởi vẻ đẹp khó cưỡng của Verity lúc trẻ. Đồng thời cảm thấy ớn lạnh với Verity hiện tại, người dường như chỉ là một bóng ma vật vờ trong dinh thự Crawford.\n\nDakota Johnson cũng cuốn hút và mang đến chút gì u tối cho một nhân vật có quá khứ phức tạp như Lowen. Bên cạnh đó là Josh Hartnett rất vừa vặn, tạo được tương tác tốt với cả hai bạn diễn."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_vt_4.jpg',
                    'caption' => 'Ánh nhìn lạnh lẽo và toan tính của Verity bên ly rượu vang'
                ],
                [
                    'type' => 'text',
                    'content' => "Dù vậy, dàn cast tốt cũng không cứu được kịch bản của Bí Mật Bị Chôn Vùi. Dù có nhiều chất liệu hấp dẫn, khởi đầu khá cuốn nhưng tiếc là càng về sau mọi thứ càng hỗn loạn. Và đặc biệt là cú twist không được như mong đợi.\n\nGone Girl (2014) của David Fincher có thể nói là một mẫu mực của dòng phim thriller, bí ẩn gia đình. Nó cũng xoay quanh một nữ nhà văn nổi tiếng với tâm lý phức tạp, đen tối. Và thực sự có một cú twist và cái kết gây sốc nặng nề. Thậm chí khiến nhiều khán giả trẻ tuổi khủng hoảng về… hôn nhân ở thời điểm phim ra mắt."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_vt_5.png',
                    'caption' => 'Lowen lần mò giữa mớ bản thảo và những bí mật rùng mình'
                ],
                [
                    'type' => 'text',
                    'content' => "Bí Mật Bị Chôn Vùi (Verity) có sức hút từ dàn sao và bầu không khí bí ẩn, nhuốm màu sắc dục. Tiếc rằng phim cũng vướng điểm yếu từng gây tranh luận ở nguyên tác: cú twist thiếu thuyết phục và hành động nhân vật gượng ép. Dẫn đến một cái kết gây hoài nghi nhiều hơn kinh ngạc."
                ]
            ]
        ],
        [
            'title' => 'Út Lan 2: Nỗi sợ tâm linh miền sông nước được đưa lên màn ảnh',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/review_ul2_1.png',
            'excerpt' => 'Út Lan 2 lấy bối cảnh một ngôi làng ven sông ở Nam Bộ, xoay quanh gia đình thợ bắt rắn là Đen (Nam Phương) cùng vợ và cô con gái nhỏ...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Út Lan 2 lấy bối cảnh một ngôi làng ven sông ở Nam Bộ, xoay quanh gia đình thợ bắt rắn là Đen (Nam Phương) cùng vợ (Khánh Tiên Leona) và cô con gái nhỏ. Vào một ngày, Đen bắt được một con rắn 2 đầu kỳ lạ.\n\nBất chấp những lời đồn rằng đây là điềm gở, sẽ gây nên cái chết, Đen bán con rắn 2 đầu cho dì Tư (NSƯT Kiều Oanh) – một người phụ nữ giàu có trong làng, có dính dáng đến thuật luyện máu rắn."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ul2_2.jpg',
                    'caption' => 'Khung cảnh rừng tràm U Minh Thượng u tịch, hùng vĩ và đầy bất an'
                ],
                [
                    'type' => 'text',
                    'content' => "Bắt đầu từ đây, nhiều sự kiện bí ẩn, quỷ dị ập đến gia đình Đen. Cô vợ bị rắn cắn rồi qua đời. Cô con gái Thương cũng bắt đầu có những hành vi kỳ lạ, tựa như bị một thế lực tà ác nào đó thao túng. Thậm chí cô bé còn tuyên bố “Dưới sông còn nhiều người lắm”.\n\nKhông chỉ gia đình Đen, lần lượt những người trong làng, người nhà dì Tư đều bị tấn công. Cô cháu gái của dì Tư là Lan (Kiều Diễm) cũng bắt đầu gặp những hiện tượng kỳ lạ không thể lý giải bằng lời. Và hóa ra tất cả những điều này có liên quan đến một bí mật trong quá khứ."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ul2_3.jpg',
                    'caption' => 'Những chuyến đò trên dòng sông chở theo những bí mật ghê rợn'
                ],
                [
                    'type' => 'text',
                    'content' => "Không khí ma quái, quỷ dị vùng sông nước. Một trong những điểm sáng của phim Út Lan 2 chính là mang đến bầu không khí rùng rợn, với những nỗi sợ tâm linh nơi miền sông nước. Các chất liệu rừng cây, con nước, thuyền bè và ngôi làng biệt lập được sử dụng hiệu quả.\n\nTheo chia sẻ của ekip Út Lan 2, thì phim được ghi hình ở Rừng Quốc gia U Minh Thượng. Nhờ đó những cảnh sông nước, rừng cây vừa u tịch vừa hùng vĩ với những khung hình vừa đẹp vừa bất an. Chính những điều này góp phần tạo nên không khí ma mị, bí ẩn xuyên suốt phim."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ul2_4.jpg',
                    'caption' => 'Ngôi nhà cổ giữa rừng đêm huyền bí và lạnh lẽo'
                ],
                [
                    'type' => 'text',
                    'content' => "Những chất liệu tâm linh ở vùng sông nước cũng được lồng ghép khéo léo trong phim. Đó là sự xuất hiện của con rắn 2 đầu, thuyết Hà Bá đưa dâu, thuật luyện máu rắng và cả tục thủy táng. Tất cả giúp tạo nên một nỗi sợ rất bản địa và gần gũi.\n\nĐặc biệt hình tượng con rắn, những chi tiết liên quan đến rắn xuất hiện xuyên suốt phim khiến người ta không khỏi rùng mình, ớn lạnh. Tạo hình Hà Bá được hóa trang khá ấn tượng. Nhất là phân đoạn Hà Bá đưa dâu tuy ngắn nhưng vô cùng rùng rợn, ma quái."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ul2_5.png',
                    'caption' => 'Phân đoạn rùng rợn và ma mị về tục Hà Bá đưa dâu'
                ],
                [
                    'type' => 'text',
                    'content' => "Những chi tiết về bí ẩn trong quá khứ được đưa ra một cách nửa vời. Nhân vật dường như chỉ được sinh ra như một công cụ để phục vụ cho cốt truyện. Đến nỗi khi cú twist thật sự của phim được hé lộ. Thay vì tạo được cảm xúc mạnh cho khán giả, nó lại đem đến một cảm giác rất khó tả.\n\nCác nhân vật trong Út Lan 2 hầu như đều nhợt nhạt, thiếu sinh khí. Cũng không hẳn do diễn viên, mà do thiết lập nhân vật trong phim có vấn đề. Nổi bật nhất là nam chính Đen (Nam Phương) trong hành trình đầy hoang mang cứu lấy con gái mình. Và dì Tư (NSƯT Kiều Oanh) người phụ nữ giàu có bí ẩn thường uống máu rắn. Nhưng cả hai nhân vật này đều không mang đến mấy cảm xúc cho khán giả."
                ]
            ]
        ],
        [
            'title' => 'Hope Vùng Tử Địa: Tham Vọng Nâng Tầm Của Điện Ảnh Hàn Quốc',
            'genre' => 'Hành Động',
            'thumb' => 'assets/review_hope_1.jpg',
            'excerpt' => 'Nhà làm phim lừng danh Na Hong Jin chấp nhận bỏ qua nhiều yếu tố để có thể “phiêu đến cùng” với phim mới Hope Vùng Tử Địa! Tại cảng Hope gần vùng biên giới đột nhiên phát hiện một con bò chết bất thường...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Nhà làm phim lừng danh Na Hong Jin chấp nhận bỏ qua nhiều yếu tố để có thể “phiêu đến cùng” với phim mới Hope Vùng Tử Địa! Tại cảng Hope gần vùng biên giới đột nhiên phát hiện một con bò chết bất thường. Ban đầu, đồn trưởng Bum Seok và cậu em họ xa – thợ săn Sung Ki đoán do hổ gây ra. Thế nhưng, mọi thứ bắt đầu diễn biến theo chiều hướng chẳng ai ngờ tới. Một sinh vật lạ vô cùng to lớn và hung hãn xuất hiện và gây ra vô số thương vong. Bum Seok phải vượt qua sợ hãi để chiến đấu cùng “quái vật” cao và mạnh hơn anh gấp nhiều lần. Cùng lúc đó, trong quá trình tìm kiếm giữa rừng già, Sung Ki và các thợ săn khác tình cờ tìm ra con tàu du hành vũ trụ khổng lồ… Hope là phim hành động, giả tưởng, thêm chút tâm lí, hài hước và cả tôn giáo. Tác phẩm được Na Hong Jin dày công chuẩn bị để trở lại màn ảnh rộng sau chục năm vắng bóng. Đây cũng là bộ phim chiếu rạp có kinh phí cao nhất lịch sử điện ảnh Hàn Quốc. Khi trình chiếu tại Liên hoan phim Cannes, Hope nhận tràng pháo tay kéo dài 6 phút."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hope_2.jpg',
                    'caption' => 'Bầu không khí căng thẳng bao trùm thị trấn hẻo lánh khi sinh vật lạ xuất hiện'
                ],
                [
                    'type' => 'text',
                    'content' => "Do Na Hong Jin vừa làm đạo diễn, biên kịch kiêm cả nhà sản xuất, Hope mang đậm dấu ấn cá nhân nhà làm phim 52 tuổi. Hơi khác các xuất phẩm “cộp mác Na Hong Jin” trước đây, cốt truyện Hope đơn giản, dễ hiểu, thậm chí dễ dàng phát hiện một số lỗ hổng kịch bản nhưng vẫn hấp dẫn, gay cấn, cuốn hút từ đầu đến cuối. Dĩ nhiên, sự điên rồ cố hữu của người từng làm nên phim hay The Wailling được giữ trọn vẹn. Nhịp phim rất độc đáo. Hơn hai tiếng rưỡi không hẳn lúc nào cũng gay cấn căng thẳng. Ngược lại, khoảng hai mươi phút đầu, khán giả sẽ hơi sốt ruột. Người ta phải theo anh đồn trưởng Bum Seok chạy lòng vòng khắp thị trấn hồi lâu, chứng kiến đủ cảnh đổ nát và chết chóc, nghe đủ thứ âm thanh đáng sợ, nhìn thấy những đòn tấn công khủng khiếp từ xa, cảm nhận sự nghẹt thở… nhưng bóng dáng sinh vật lạ vẫn chẳng thấy đâu. Và rồi, khi “nó” xuất hiện từ bóng tối, chắc chắn lượng adrenalin trong máu công chúng sẽ tăng vọt. Tương tự, người xem cần kiên nhẫn xem nhóm Sung Ki lần mò giữa rừng tìm dấu vết để có thể trải nghiệm cảm giác ngàn cân treo sợi tóc sau đó. Có thể nói, các trường đoạn chiến đấu trong Hope đều rất đáng xem, luôn khiến khán giả giật mình thon thót giữa rạp chiếu phim. Ngoài đạo diễn Na Hong Jin, công đầu mang đến những phân đoạn đã mắt này thuộc về nhà quay phim Hong Kyung Pyo. Anh là người quen cũ với Na Hong Jin trong The Wailling, cộng tác cùng Lee Chang Dong thực hiện Burning và chính là quay phim đứng sau tuyệt phẩm thời đại do Bong Joon Ho làm đạo diễn – Parasite. Nhà chế tác âm nhạc Michael Abels cũng góp phần rất lớn trong việc đẩy cảm xúc lên đến cao trào. Chẳng có gì ngạc nhiên nếu nhìn vào bảng thành tích của ông. Nhạc sĩ người Mỹ này từng tham gia các phim kinh dị gây sốc cộp mác Jordan Peele: Get Out, Us, Nope."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hope_3.jpg',
                    'caption' => 'Hwang Jung Min hóa thân xuất sắc vào vai đồn trưởng Bum Seok quả cảm nhưng đầy nhân tính'
                ],
                [
                    'type' => 'text',
                    'content' => "Hwang Jung Min là ngôi sao thực lực trên màn ảnh Hàn Quốc. Đảm nhận vai đồn trưởng Bum Seok, anh mang đến hình ảnh vừa quen vừa lạ. Là kiểu nhân vật chính chánh trực, gắng sức gánh trách nhiệm trên vai nhưng Bum Seok lại rất “con người”. Anh không có thực lực phi thường, can đảm hay mạnh mẽ hơn ai. Bum Seok biết sợ, biết run, cũng có khi hèn nhát… Tuy vậy, khán giả khó thể ghét anh."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hope_4.jpg',
                    'caption' => 'Jo In Sung rũ bỏ vẻ ngoài hào nhoáng để vào vai chàng thợ săn Sung Ki gai góc'
                ],
                [
                    'type' => 'text',
                    'content' => "Ngôi sao điện ảnh nổi danh đẹp như tượng Jo In Sung phá cách bằng anh chàng Sung Ki chẳng khác nào được “trời độ”. Bao phen bầm dập, vẫn sống tốt. Che đi khuôn mặt đẹp trai bằng tạo hình bụi bặm và bộ râu xồm xoàm nhưng nhân vật của anh “đẹp như diễn viên điện ảnh” trong mắt cô cảnh sát Sung Ae."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hope_5.jpg',
                    'caption' => 'Nữ cảnh sát Sung Ae (Ho Yeon) quyết liệt trong cuộc chạm trán quái vật ngoài hành tinh'
                ],
                [
                    'type' => 'text',
                    'content' => "Quen mặt với đại chúng nhờ Squid Game và giới thời trang xa xỉ, Ho Yeon có bước đột phá lớn trong sự nghiệp điện ảnh nhờ Hope. Nét đẹp lạ cùng tính cách ngoài lạnh trong ấm của nữ cảnh sát Sung Ae dễ dàng chinh phục các khán giả khó tính. Khoảnh khắc Sung Ae bước xuống xe, rút súng và nã thẳng vào quái vật là một trong những khoảnh khắc “thỏa mãn” nhất phim. Na Hong Jin cũng gây bão khi mời hai ngôi sao Hollywood – Michael Fassbender và Alicia Vikander vào vai hai sinh vật ngoài hành tinh Ma’veyyo và J’aur. Dù chủ yếu diễn xuất bằng đôi mắt, “Magneto một thời” vẫn đủ sức làm người xem run rẩy với thần thái áp đảo. Gần hai mươi năm làm phim, Na Hong Jin chỉ mới cho ra đời 4 phim điện ảnh. Mỗi tác phẩm đều tiêu tốn nhiều năm chắt lọc, nghiên cứu, chuẩn bị và thực hiện. Nếu đã yêu thích The Chaser, The Yellow Sea, The Wailing, chắc chắn, khán giả không có lí do gì để bỏ qua Hope Vùng Tử Địa!"
                ]
            ]
        ],
        [
            'title' => 'Hộ Linh Tráng Sĩ: Hành Trình Đưa Phim Sử Việt Về Vị Trí Xứng Đáng',
            'genre' => 'Hành Động',
            'thumb' => 'assets/review_hlts_1.jpg',
            'excerpt' => 'Là quốc gia có bề dày lịch sử lâu đời, Việt Nam lại gặp nhiều khó khăn khi muốn phát triển văn hóa lịch sử vì chiến tranh liên miên cũng như việc đứt gãy văn hóa...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Là quốc gia có bề dày lịch sử lâu đời, Việt Nam lại gặp nhiều khó khăn khi muốn phát triển văn hóa lịch sử vì chiến tranh liên miên cũng như việc đứt gãy văn hóa do đạn bom, cướp phá... Các nhà làm phim lịch sử, nhất là ai dám làm thời phong kiến – đòi hỏi sự chuẩn bị lẫn tài lực khổng lồ xứng đáng nhận được vô vàn tràng pháo tay khích lệ. Họ phải dày công nghiên cứu lịch sử, tỉ mỉ dệt nên hoa văn trang phục, tìm hiểu điệu bộ, nghi lễ… để thực hiện một bộ phim chắc chắn sẽ chịu muôn vàn ánh mắt “soi xét”. Điều này chẳng dễ dàng chút nào! Là tác phẩm do nhà làm phim kì cựu Nguyễn Phan Quang Bình làm đạo diễn kiêm đồng biên kịch, Hộ Linh Tráng Sĩ – Bí Ẩn Mộ Vua Đinh chỉn chu từ bước triển khai đầu tiên."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hlts_2.jpg',
                    'caption' => 'Hệ thống cổ phục và giáp trụ thời Đinh được đầu tư nghiên cứu vô cùng tỉ mỉ, công phu'
                ],
                [
                    'type' => 'text',
                    'content' => "Đoàn phim kết hợp với ngành chức năng tỉnh Ninh Bình, mở hội thảo chuyên sâu nghiên cứu về cổ phục, binh khí thời Đinh để sử dụng làm tư liệu khi quay. Hệ thống phục trang của Hộ Linh Tráng Sĩ có thể xem là đồ sộ và tinh xảo nhất, tôn vinh trọn vẹn giá trị di sản văn hóa dân tộc. Bước đầu, Hộ Linh Tráng Sĩ – Bí Ẩn Mộ Vua Đinh đã sở hữu một điểm cộng. Nhắc tới những vị vua vĩ đại trong lịch sử Việt Nam, công chúng sẽ nghĩ ngay đến các bậc quân vương chiến thắng ngoại xâm như Trần Thái Tông, Trần Thánh Tông, Trần Nhân Tông, Lê Thái Tổ, Quang Trung… Bậc có công dời đô như Lý Thái Tổ hay Lê Thánh Tông - người ra lệnh biên soạn luật Hồng Đức. Tuy nhiên, Đại Thắng Minh Hoàng đế – vị vua “cờ lau tập trận” dù thời gian trên ngôi khá ngắn ngủi vẫn là vị hoàng đế đầu tiên, đặt nền móng cho Đại Cồ Việt lúc đó và Đại Việt sau này, không cúi đầu trước ngoại bang Hộ Linh Tráng Sĩ lấy bối cảnh cuối đời Đinh Tiên Hoàng, sau khi ông và con trai trưởng – Nam Việt Vương Đinh Liễn chẳng may Đỗ Thích ám sát. Vốn đã dự liệu ngày mình băng hà từ trước, Đinh Tiên Hoàng chuẩn bị sẵn kế hoạch “cửu cửu trùng dương” – Bảy tráng sĩ sẽ đưa chín mươi chín cỗ quan tài nhà vua về nơi bí mật, trấn giữ long mạch linh thiêng, đời đời bảo vệ quốc gia. “Nếu để bí mật đó rơi vào tay giặc thì dẫu có giữ được kinh thành, con cháu của chúng ta vẫn ngàn đời làm nô lệ.” Truyền thuyết dân gian từ hơn ngàn năm trước được đưa lên màn ảnh rộng. Dùng chất liệu lịch sử và huyền sử dệt nên bản anh hùng ca về tình yêu dân tộc là một nước đi thông minh của ekip làm phim, tránh tranh cãi trong lịch sử nhưng vẫn để công chúng cảm nhận rõ ràng thời kì hào hùng của nhân dân Đại Cồ Việt. Điểm cộng thứ ba chính là bối cảnh Ninh Bình tuyệt đẹp. Ninh Bình “lọt mắt xanh” các nhà làm phim trong và ngoài nước bấy lâu. Năm 2017, vùng đất này từng khiến cho toàn thế giới sửng sốt với những khung hình đẹp như tranh từ Kong: Skull Island. Tuy nhiên, chỉ khi trở thành bối cảnh cho chính nó vào ngàn năm trước – kinh đô Hoa Lư, Ninh Bình mới được khai thác triệt để từng góc máy từng khung hình từng thước phim, mang đến cái nhìn rõ nét nhất về vùng đất cố đô non xanh nước biếc, hùng vĩ nên thơ vô cùng. Dĩ nhiên, sao có thể bỏ qua phần võ thuật với đạo diễn hành động Johnny Trí Nguyễn. Anh là tên tuổi nổi bật hàng đầu, từng đứng sau nhiều pha hành động nức lòng công chúng trong loạt phim chiếu rạp: Khát Vọng Thăng Long, Thiên Mệnh Anh Hùng hay Dòng Máu Anh Hùng... Ngay khi biết Johnny Trí Nguyễn là đạo diễn hành động của Hộ Linh Tráng Sĩ, khán giả vô cùng yên tâm, chắc chắn rằng cảnh đối kháng trong phim không-thể-dở. Quả đúng là vậy, nhờ việc đội ngũ diễn viên và casscadeur luyện tập suốt hơn nửa năm, sáng tạo cả hệ thống võ học riêng dành cho phim, Hộ Linh Tráng Sĩ làm người xem vô cùng đã mắt bởi những màn xáp lá cà gay cấn, phi thân đầy ấn tượng, chẳng kém gì các tác phẩm cổ trang Hoa ngữ nổi danh. Tuy nhiên, việc đầu tư combat hơi quá tay đôi lúc khiến bộ phim trở nên lan man, thiếu đất triển khai nội dung chính."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hlts_3.jpg',
                    'caption' => 'Tuấn Trần (Nguyên Phong) và Trần Thiên Tú (An Nhiên) trong câu chuyện tình cảm trắc trở'
                ],
                [
                    'type' => 'text',
                    'content' => "Tuấn Trần (Nguyên Phong) và Trần Thiên Tú (An Nhiên) đều tận tâm với nghề. Tuấn Trần đứt dây chằng khi quay phim còn Thiên Tú phải tập võ 5 tiếng/ ngày để vào vai nàng tiểu thư quyền cước hơn người. Thế nhưng, việc ekip làm phim dành kha khá đất diễn phát triển tình cảm cả hai vô tình khiến câu chuyện bi tráng về bảy nghĩa sĩ bị lấn át."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hlts_4.jpg',
                    'caption' => 'Những cảnh quay đại cảnh kỵ binh dàn trận hùng tráng tại cố đô Hoa Lư, Ninh Bình'
                ],
                [
                    'type' => 'text',
                    'content' => "Đâu khó nhận ra, thời lượng Hộ Linh Tráng Sĩ đã cắt xén rất nhiều nhằm ra rạp chiếu phim với một phiên bản không-quá-dài 155 phút. Thay vì dành thời gian cho Nguyên Phong và An Nhiên tâm sự, nếu phát triển tuyến nhân vật hàng tướng Diệp Quang Bình, Quan Văn, hữu tướng quân… thì bản anh hùng ca đầy bi thương này sẽ đẩy lên đến tột cùng cảm xúc, bộ phim chắc chắn lấy nước mắt hơn nữa. Lời thoại đôi chỗ xen lẫn ngôn ngữ hiện đại, tuy dễ khiến người xem ấn tượng hoặc cảm thấy hài hước nhưng lại làm “lệch đường ray” bản anh hùng ca vốn đầy rẫy đau thương. “Đỉnh núi linh thiêng, ghi danh tráng sĩ không về. Rừng tối hang sâu, mang theo bí mật ngàn năm”. Bản thân câu chuyện vốn hấp dẫn, sa đà vào việc gây cười vô tình ảnh hưởng đến tổng thể. Ngoài ra, việc lạm dụng cắt dựng các tình tiết song song cũng khiến mạch phim ảnh hưởng, đôi lúc làm khán giả khó hiểu và khó theo kịp."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hlts_5.jpg',
                    'caption' => 'Lê Vũ Long tái hiện một Đinh Tiên Hoàng uy nghiêm, đĩnh đạc và đầy thần thái bậc đế vương'
                ],
                [
                    'type' => 'text',
                    'content' => "Hộ Linh Tráng Sĩ sở hữu dàn diễn viên có thể nói là thuộc hàng đỉnh nhất điện ảnh Việt Nam như Đỗ Thị Hải Yến, Quách Ngọc Ngoan, Johnny Trí Nguyễn, NSND Tự Long, Dannis Nguyễn, Hứa Vĩ Văn, Tuấn Trần, Trần Thiên Tú, Đăng Trần, Lê Minh Thuấn… Đặc biệt, tuy đất diễn ít ỏi nhưng Lê Vũ Long đã tạo nên một Đinh Tiên Hoàng vô cùng ấn tượng. Thần thái uy nghi, giọng nói trầm ổn, sự đĩnh đạc và ung dung của bậc quân vương được ông thể hiện vô cùng xuất sắc. Đinh Bộ Lĩnh của Lê Vũ Long chỉ lướt qua màn ảnh nhưng sẽ là thử thách rất lớn với bất cứ diễn viên nào muốn tái hiện nhân vật này. Mỗi bộ phim mới về lịch sử ra đời là một nấc thang đưa giới trẻ đến gần, hiểu biết hơn nền văn hóa bốn ngàn năm văn hiến của dân tộc. Những tác phẩm mở đường dẫu còn ít nhiều thiếu sót vẫn nên ngợi khen và ủng hộ. Tiếp nối và tiếp nối, đem phim lịch sử Việt đến vị thế xứng đáng trong dòng phim điện ảnh."
                ]
            ]
        ],
        [
            'title' => 'Bóng Ma Nhà Hát: Cú bắt tay "chữa lành" giữa người và ma',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/review_bmnh_1.jpg',
            'excerpt' => 'Trong Bóng Ma Nhà Hát (2026), tại công ty bất động sản nọ, có một anh chàng tên Tuấn “Bất Bại”. Đơn giản là vì dự án nào vào tay anh cũng đều thành công, đơn nào cũng chốt, khách nào cũng vơ...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Trong Bóng Ma Nhà Hát (2026), tại công ty bất động sản nọ, có một anh chàng tên Tuấn “Bất Bại”. Đơn giản là vì dự án nào vào tay anh cũng đều thành công, đơn nào cũng chốt, khách nào cũng vơ.\n\nNói ngắn gọn là một người bán mình cho tư bản mẫn cán với kỳ vọng rất đơn giản - được công ty đền đáp xứng đáng bằng vị trí phó giám đốc. Tài có, nỗ lực có, vấn đề duy nhất ở đây là Tuấn làm việc cho công ty gia đình."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_bmnh_2.png',
                    'caption' => 'Nhà hát Vàng Son hoang phế, nơi chứa chấp những bí ẩn tâm linh rợn người'
                ],
                [
                    'type' => 'text',
                    'content' => "Chức không thấy đâu, chỉ thấy cánh cửa thăng tiến đóng lại trước mặt mình vì thua ngay cuộc thi đầu thai. Bất bình, Tuấn xin bà chủ một cơ hội chứng minh bản thân. Bà đồng ý và giao cho anh Nhà hát Vàng Son.\n\nTrong vòng một tháng, Tuấn không chỉ phải đưa nhà hát này hoạt động trở lại, mà nó còn phải sinh lời. Nghe có vẻ đơn giản, nếu nơi đây không phải là nhà của một hồn ma nữ ghê gớm. Không sao. Ma cũng làm cổ đông được. Hợp tác đi chị áo trắng gì ơi."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_bmnh_3.png',
                    'caption' => 'Tuấn chuẩn bị sân khấu và các nghi thức kỳ quặc để phục hồi Nhà hát Vàng Son'
                ],
                [
                    'type' => 'text',
                    'content' => "Bóng Ma Nhà Hát (2026) đúng là đơn giản và an toàn, nhưng ý nghĩa là có đủ. Nó không phải là một câu chuyện vô tri, mà đánh vào nguyện vọng dang dở của người âm và nỗi lòng của người dương.\n\nToàn bộ bộ phim là một vở kịch với khiếu hài hước là một điểm sáng. Những gương mặt diễn viên trong đây vốn chuyên trị hài. Nên không quá khó để họ cùng nhau tấu lên màn hài tính huống ăn ý. Sự phóng đại là có chủ ý và không ai trong đây sợ “cringe”."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_bmnh_4.png',
                    'caption' => 'Biểu cảm hài hước của Tuấn khi tự trang bị chuỗi tỏi và bùa chú phòng thân'
                ],
                [
                    'type' => 'text',
                    'content' => "Chỉ là hài tình huống nhưng được dùng khéo léo và đúng chỗ. Những tiếng cười được khơi gợi tự nhiên, đúng chỗ, đúng lúc, và được tiết chế. Đó là dấu hiệu tích cực cho phim.\n\nBóng Ma Nhà Hát (2026) biết cách đặt giới hạn giữa hài và bi. Vì khi phim quyết định nghiêm túc, chẳng có màn pha trò lạc quẻ nào xen vào. Sau màn dạo đầu khiến người ta cười phá lên, phim chuyển tiếp đến những màn nội tâm nhân vật có nhiều chuyện muốn nói."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_bmnh_5.jpg',
                    'caption' => 'Cú bắt tay đồng lòng đầy cảm xúc và "chữa lành" giữa người sống và người cõi âm'
                ],
                [
                    'type' => 'text',
                    'content' => "Ai cũng có lý do, ai cũng có giấc mơ dang dở, những mục tiêu chưa kịp hoàn thành tập trung dưới nhà hát Vàng Son như số phận an bài. 97 phút không dài, nhưng đủ để nhấn nhá những nỗi lòng ấy. Hóa ra người và ma, ai cũng có chấp niệm, những chấp niệm mà chúng ta cũng đấu tranh hằng ngày.\n\nKhông quá khó để cảm những gì mà Bóng Ma Nhà Hát (2026) muốn nói. Bộ phim không có lối kể dài dòng nhiều ẩn dụ. Xét về mặt nghệ thuật, điều đó không được đánh giá cao. Nhưng đối với một bộ phim đề cao ý nghĩa và tính giải trí, điều đó không quá trang trọng. Bóng Ma Nhà Hát (2026) mang đến một câu chuyện thuần giải trí, nhưng không phải là kiểu phim mì ăn liền. Nó chọn một cách kể không quá phức tạp, nhưng có đủ ba phần trọn vẹn."
                ]
            ]
        ],
        [
            'title' => 'Minions & Quái Vật: Vô Tri Vẫn Hốt Bạc Tỉ Đô?',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/review_mnqv_1.jpg',
            'excerpt' => 'Xuất hiện lần đầu trong Despicable Me (2010) – bộ phim điện ảnh đầu tiên của hãng Illumination, Minions chỉ là nhân vật phụ, mấy nhóc vàng tươi vốn là nét hài hước bổ sung cho Gru...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Xuất hiện lần đầu trong Despicable Me (2010) – bộ phim điện ảnh đầu tiên của hãng Illumination, Minions chỉ là nhân vật phụ, mấy nhóc vàng tươi vốn là nét hài hước bổ sung cho Gru – nhân vật chính vốn được xây dựng rất độc đáo và cuốn hút. Dù Gru vẫn thành công gây ấn tượng với công chúng nhưng sự hài hước, ngốc nghếch, những câu thoại chẳng ai hiểu nổi cùng cụm từ “Banana” huyền thoại đã giúp Minions giật spotlight một cách thần kì. Chúng tiếp tục góp mặt ở Despicable Me 2 (2013), tăng đất diễn rõ rệt. Chưa dừng lại, năm 2015, Minions chính thức có phim chiếu rạp của riêng mình. Tính đến nay, Minions 1 là tác phẩm bị đánh giá thấp nhất loạt phim Kẻ Trộm Mặt Trăng, cả khán giả lẫn giới chuyên môn đều chỉ cho số điểm trung bình. Tuy nhiên, bộ phim có kinh phí 74 triệu USD này lại đạt doanh thu 1,15 tỉ USD; trở thành tác phẩm đầu tiên không dán nhãn Disney hay Pixar phá kỉ lục tỉ đô. Năm 2022, Minions: The Rise Of Gru ra mắt đạt số điểm đẹp hơn nhiều. Dẫu doanh thu không đạt tỉ đô nhưng con số 940 triệu USD so cùng kinh phí 100 triệu USD vẫn đủ làm các nhà làm phim Illumination thỏa mãn. Gần đây nhất, Despicable Me 4 (2024), với vốn đầu tư 100 triệu USD đã thu về 986 triệu USD dù giới chuyên môn chỉ đánh giá phim chất lượng tầm trung. Thế đấy, số điểm hay-dở quan trọng đấy nhưng doanh thu và hệ thống sản phẩm ăn theo khổng lồ còn quan trọng hơn. Có lẽ, điều Illumination quan tâm nhất khi ra mắt Minions & Monsters (2026) là phim có phá được mốc tỉ đô như Minions (2010) hay Despicable Me 3 (2017) không thôi. Công chúng ra rạp chiếu phim xem “chuối vàng” do họ thích chứ đâu phải vì muốn xem phim hay tầm cỡ đề cử Oscar!"
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_mnqv_2.jpg',
                    'caption' => 'Minion James với chiếc máy quay phim cổ điển ôm ấp giấc mơ làm phim tại Hollywood'
                ],
                [
                    'type' => 'text',
                    'content' => "Tuy vẫn dựa trên công thức thành công cũ là sự vô tri đáng yêu của Minions nhưng Minions & Monsters là phần phim táo bạo khi tạm thời cho dàn Minions được yêu thích cuồng nhiệt Bob, Kevin và Stuart nghỉ ngơi mà “debut” nhóm Minions mới. Đó là James, Henry, Ed, Dick… Bối cảnh lần này là xứ sở phồn hoa mà bất kì người làm việc trong ngành công nghiệp điện ảnh nào cũng muốn tới một lần – Hollywood."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_mnqv_3.jpg',
                    'caption' => 'Bộ ba Minions thực hiện nghi thức gọi hồn quái vật đầy hài hước và ngây ngô'
                ],
                [
                    'type' => 'text',
                    'content' => "Nước Mỹ cuối thập niên 20, Minions đến và phủ sắc vàng khắp kinh đô điện ảnh. Trong số đó, James - Minion có niềm đam mê bất tận với những câu chuyện bỗng tìm thấy giấc mơ đời mình – chú muốn làm phim. Khi được đạo diễn kì cựu Max khuyến khích, James quyết định thực hiện tác phẩm Minions & Monsters cùng sự giúp đỡ của hai người bạn thân Henry và Ed. Muốn quay phim dĩ nhiên cần có quái vật. Thế là, bộ ba Minions vô tri quyết định gọi hồn quái vật… Minions & Quái Vật dài 90 phút với cốt truyện đơn giản, phản diện giản đơn, mọi thứ đều được giải quyết nhanh gọn lẹ dẫn đến vài điểm đáng tiếc. Đầu tiên, phản diện Minions & Monsters chỉ đỡ ngây ngô hơn đám Minions một tẹo, không gây ấn tượng bằng Scarlet Overkill (Minions) hay Wild Knuckles (Minions: The Rise Of Gru). Chắc hẳn, ưu điểm của nhân vật này chính là giúp Illumination có thêm nhân vật để bán hàng ăn theo."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_mnqv_4.jpg',
                    'caption' => 'Đạo diễn kì cựu Max (do ngôi sao Christoph Waltz lồng tiếng) trên phim trường Hollywood'
                ],
                [
                    'type' => 'text',
                    'content' => "Một tiếng rưỡi cũng là thời lượng quá ít ỏi nếu muốn xây dựng những nhân vật phụ đủ ấn tượng. Đạo diễn Max dù rất tốt bụng chăm lo đám Minions, dám đấu tranh vì chúng lại khá mờ nhạt và mất hút ở giai đoạn sau; dẫu người lồng tiếng là ngôi sao hai lần cầm tượng vàng - Christoph Waltz! Tuy nhiên, không vì thế mà cho rằng bộ phim chẳng có gì đọng lại."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_mnqv_5.jpg',
                    'caption' => 'Tình bạn gắn bó keo sơn và tinh thần đồng đội ấm áp giữa các chú Minions'
                ],
                [
                    'type' => 'text',
                    'content' => "Trước hết là tình cảm gắn bó sâu sắc giữa những Minions. Nếu đã từng thích mê mối quan hệ keo sơn gắn bó giữa Bob, Kevin và Stuart thì chắc chắn bạn sẽ cảm động hệt vậy với bộ ba James, Henry và Ed. Mỗi nhóc Minions có một cá tính riêng. Chúng dễ mắc lỗi, gây đủ thứ rắc rối nhưng luôn ủng hộ nhau hết mình và không bao giờ bỏ bạn khi nguy nan. Nhất là James và Henry, có thể coi là tri kỉ “vào sinh ra tử”! Minions phần 3 cài cắm nhiều ẩn ý mỉa mai Hollywood hoa lệ, hậu trường những bộ phim hay thói vắt chanh bỏ vỏ của các ông lớn hãng phim. Tương tự Minions (2015), Minions & Monsters có trứng Phục Sinh về chính trị giai đoạn trước đại khủng hoảng. Minions & Monsters là tác phẩm dễ xem, dễ cảm và có thể khiến bạn ra rạp nhiều lần mà không thấy nhàm chán. Với người yêu mến Bob, Kevin và Stuart cũng đừng buồn, bộ ba huyền thoại vẫn xuất hiện cameo trong credit của phim cùng Gru. Hãy ngồi lại tới cuối, đừng bỏ lỡ những thước phim bonus siêu hài hước này nhé! Phim mới Minions & Monsters khởi chiếu 01.07 tại các rạp chiếu phim toàn quốc. Trải nghiệm đặc biệt hơn khi thưởng thức ở phòng chiếu IMAX Laser, Dolby Vision+Atmos, Onyx x Dolby Atmos, Cine de Kids…"
                ]
            ]
        ],
        [
            'title' => 'Toy Story 5: Cảm xúc đầy hoài niệm nhưng thiếu bứt phá',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/review_ts5_1.png',
            'excerpt' => 'Lấy bối cảnh sau các sự kiện của Toy Story 4, Bonnie giờ đây đã lớn hơn và bắt đầu có những sở thích mới. Thay vì dành hàng giờ chơi cùng những món đồ chơi như trước...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Lấy bối cảnh sau các sự kiện của Toy Story 4, Bonnie giờ đây đã lớn hơn và bắt đầu có những sở thích mới. Thay vì dành hàng giờ chơi cùng những món đồ chơi như trước, cô bé ngày càng bị cuốn hút vào các thiết bị điện tử hiện đại."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ts5_2.png',
                    'caption' => 'Bonnie dần bị thu hút bởi các thiết bị thông minh và bỏ quên đồ chơi truyền thống'
                ],
                [
                    'type' => 'text',
                    'content' => "Sự xuất hiện của Lilypad – một thiết bị điện tử thông minh được thiết kế để trở thành người bạn đồng hành của trẻ em, nhanh chóng khiến vị trí của các món đồ chơi truyền thống bị lung lay. Không chỉ thu hút toàn bộ sự chú ý của Bonnie, Lilypad còn khiến những món đồ chơi khác dần bị bỏ quên trong góc phòng.\n\nĐứng trước nguy cơ đánh mất vai trò vốn có của mình, Jessie cùng những người bạn phải tìm cách chứng minh rằng giá trị của đồ chơi không nằm ở công nghệ hay khả năng tương tác thông minh, mà nằm ở trí tưởng tượng, cảm xúc và những kỷ niệm mà chúng mang lại cho trẻ em."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ts5_3.jpg',
                    'caption' => 'Lilypad – chiếc máy tính bảng ếch xanh thông minh xuất hiện trong căn phòng của Bonnie'
                ],
                [
                    'type' => 'text',
                    'content' => "Từ đây, Câu Chuyện Đồ Chơi 5 mở ra cuộc đối đầu giữa hai thế giới, một bên là những món đồ chơi truyền thống gắn liền với tuổi thơ của nhiều thế hệ, một bên là những thiết bị điện tử đại diện cho xu hướng hiện đại.\n\nĐiểm đáng chú ý nhất của Câu Chuyện Đồ Chơi 5 chính là việc Pixar lựa chọn công nghệ làm trung tâm của xung đột. Nếu những phần phim trước khai thác nỗi sợ bị bỏ rơi, bị thay thế hoặc mất đi giá trị của bản thân, thì phần phim thứ năm tiếp tục phát triển chủ đề đó dưới góc nhìn rất gần gũi với cuộc sống hiện nay."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ts5_4.png',
                    'caption' => 'Buzz Lightyear và Woody kinh ngạc trước giao diện lập trình của thiết bị điện tử mới'
                ],
                [
                    'type' => 'text',
                    'content' => "Lilypad không phải kiểu phản diện truyền thống với những âm mưu xấu xa hay tham vọng thống trị. Nhân vật này đại diện cho sự thay đổi của xã hội, nơi trẻ em ngày càng dành nhiều thời gian cho điện thoại, máy tính bảng và các thiết bị thông minh hơn là những món đồ chơi vật lý.\n\nÝ tưởng này thực sự thú vị bởi nó phản ánh một vấn đề mà nhiều bậc phụ huynh hiện đại đang đối mặt. Tuy nhiên, xét trên phương diện một nhân vật phản diện điện ảnh, Lilypad lại chưa tạo được nhiều dấu ấn."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_ts5_5.png',
                    'caption' => 'Bonnie đắm chìm trong thế giới màn hình số và bài toán kết nối cảm xúc thực sự'
                ],
                [
                    'type' => 'text',
                    'content' => "Pixar tiếp tục khai thác những chủ đề quen thuộc như tình bạn, sự trưởng thành, giá trị của ký ức và nỗi sợ bị lãng quên. Những thông điệp này được kể bằng ngôn ngữ gần gũi, hài hước nhưng vẫn đủ sức chạm tới trái tim người xem.\n\nBộ phim cũng đặt ra câu hỏi rất đáng suy ngẫm trong thời đại mà trẻ em ngày càng gắn bó với màn hình điện tử, liệu những món đồ chơi truyền thống có còn ý nghĩa hay không? Thay vì đưa ra câu trả lời cực đoan, Pixar lựa chọn hướng tiếp cận cân bằng hơn. Công nghệ không phải kẻ thù. Điều quan trọng là cách con người sử dụng nó và khả năng duy trì những kết nối cảm xúc thực sự."
                ]
            ]
        ],

        [
            'title' => 'Heo Năm Móng: Truyền Thuyết Ám Ảnh Về Cô Năm Hợi',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/review_hnm_1.jpg',
            'excerpt' => 'Heo Năm Móng là một trong những câu chuyện truyền miệng bí ẩn nhất trong dân gian. Theo lời kể của người dân Khmer...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Heo Năm Móng là một trong những câu chuyện truyền miệng bí ẩn nhất trong dân gian. Theo lời kể của người dân Khmer: Vào đầu thập niên 90, có con heo cái 5 móng được gửi đến Chùa Dơi vì dân làng không ai dám nuôi hay giết thịt một con vật có hiện tượng kỳ quái như vậy. Trong quan niệm của người Khmer, hiện tượng kỳ lạ đó chứng tỏ đây là động vật có linh tính, hoặc mang theo oán lệnh của những kẻ chết oan, hay thân heo nhưng lại bị kẹt trong nghiệp người. Và giữa những hoa văn Khmer cổ kính và ánh đỏ linh thiêng, Sa - nữ chính của Heo Năm Móng hiện lên như một linh hồn đang đứng giữa hai cõi, như thể hai số phận đang chồng lên nhau. Liệu Sa còn điều gì vướng mắc ở cõi trần? Hay chính cô là kẻ từng gây nên tội lỗi, để rồi phải gánh chịu nghiệp báo? Chất lượng của Heo Năm Móng không kém cạnh gì 2 phần phim chiếu rạp trước đây. Sở hữu một kịch bản tương đối dễ đoán nhưng có phần chặt chẽ, có chiều sâu nhất định để giữ chân khán giả. Cũng như những phim đã được ra mắt, Heo Năm Móng mượn chất liệu dân gian để lột tả góc khuất của con người. Câu chuyện về những sự méo mó trong tâm lý hay tình yêu thương mù quáng của những bậc phụ huynh được phơi bày rất trần trụi."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hnm_2.jpg',
                    'caption' => 'Cảnh tượng rùng rợn và u ám khi những cái chết bí ẩn liên tiếp xảy ra'
                ],
                [
                    'type' => 'text',
                    'content' => "Nhịp phim và không khí cũng góp phần tạo nên điểm nhấn cho phim hay. Tận dụng nhiều cú hù dọa và jumpscare liên tục để khiến khán giả hồi hộp, đồng thời mượn đó để đan xen những ẩn ý của đạo diễn. Dù lộ tạo hình ma quái từ khá sớm, khán giả vẫn không khỏi sợ hãi những hình ảnh thậm chí của chính con người trong phim. Để đến khi loạt jumpscare kết thúc và câu chuyện dần vén màn, người xem sẽ có thể hiểu rõ được những dụng ý. Heo Năm Móng của đạo diễn Lưu Thành Luân đã rất biết cách để đưa khán giả vào một phần của câu chuyện, đưa họ vào nơi mà mọi gia đình đều có thể hiện hữu câu chuyện như thế. Heo Năm Móng cũng mang đến chất liệu dân gian vô cùng đặc sắc, không chỉ là truyền thuyết về cô Năm Hợi, mà còn là những bản sắc đang dần mai một trong xã hội phát triển. Ngành nghề xiếc cân bằng trên đầu được tác giả khéo léo đưa vào như một hình thức tri ân những con người tập luyện rất vất vả nhưng đang dần bị xem nhẹ và lãng quên."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hnm_3.jpg',
                    'caption' => 'Tạo hình ma quái đầy ám ảnh đan xen nét văn hóa tâm linh Khmer cổ kính'
                ],
                [
                    'type' => 'text',
                    'content' => "Phim mới còn lên án những hành động mua thần bán thánh đang lộng hành trong suốt thời gian vừa qua. Có những người vì tiền mà bán rẻ lương tâm, dùng những thế lực tâm linh để chuộc lợi cho bản thân. Nhưng dẫu vậy, Heo Năm Móng vẫn không hoàn toàn phủ nhận sự linh thiêng của những nơi cổ kính, ngầm khẳng định câu nói \"có thờ có thiêng, có kiêng có lành\". Kỹ xảo của phim hay cũng được đầu tư khá tỉ mỉ, dù đôi chỗ có phần hơi giả nhưng nhìn chung vẫn không ảnh hưởng quá nhiều đến trải nghiệm thị giác. Bù lại, tạo hình cũng như các phân cảnh được chăm chút rất chỉn chu, đảm bảo được sự xuyên suốt để bù đắp lại phần CGI. Mảng âm thanh cũng chấp nhận được khi không bị quá nhiều tiếng động to làm giật mình, thay vào đó là những âm thanh vừa đủ không gây khó chịu."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hnm_4.jpg',
                    'caption' => 'Bộ phim tri ân nét văn hóa nghệ thuật xiếc thăng bằng dân gian truyền thống'
                ],
                [
                    'type' => 'text',
                    'content' => "Dù hay làm điên làm khùng trên tiktok, Võ Tấn Phát vẫn thể hiện được tài năng diễn xuất. Với khuôn mặt cứ ngỡ là phản diện như từng làm trong Làm Giàu Với Ma 2, anh lại quay ngoắt. Thủ vai chính đầu tay trong Heo Năm Móng, nam diễn viên đã lột tả được mọi mặt cảm xúc của nhân vật. Từ một người tham lam, dám làm tất cả mọi thứ để có được view, có được tiền donate, đến một người biết sợ, dám xả thân để giúp đỡ người khác. Võ Tấn Phát thật sự là viên ngọc sáng cần được khai thác nhiều hơn. Ngược lại với Võ Tấn Phát, Trần Ngọc Vàng lại mang một khuôn mặt \"không đáng làm phản diện\" thế nhưng anh lại vào vai cực kỳ xuất sắc. Nét diễn xuất của nhân vật có phần điên loạn được nam diễn viên thể hiện rất thành công khiến cả người trong phim chiếu rạp lẫn khán giả đều ghét. Đây có thể xem là bước ngoặt lớn để Ngọc Vàng có thể bứt phá, chứng minh được bản thân có thể phù hợp với mọi vai diễn trong tương lai."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hnm_5.jpg',
                    'caption' => 'Những phân cảnh jumpscare thót tim thử thách thần kinh khán giả'
                ],
                [
                    'type' => 'text',
                    'content' => "Dù không hoạt động điện ảnh sau nhiều năm, Ốc Thanh Vân vẫn mang lại dấu ấn đậm nét trong Heo Năm Móng với vai Jennifer. Chị Ốc nhập vai hết sức thuyết phục, tạo hình khiến nhiều người khó nhận ra, khẳng định được kinh nghiệm của bản thân. Nghệ sĩ Thanh Thủy cũng là bất ngờ khá lớn trong bộ phim mới, mang dáng vóc của một người mẹ hiền từ thương con, cô tưởng chừng bị đóng khuôn vào các nhân vật như vậy. Tuy nhiên, vai diễn lần này lại quay ngoắt, dù vẫn là hình ảnh thương con và không mang quá nhiều vẻ độc ác, những hành động và toan tính của bà Thu vẫn đủ sức khiến khán giả ngỡ ngàng.\n\nDẫu có mang đến chất liệu không quá mới, song Heo Năm Móng vẫn là bộ phim kinh dị rất đáng trải nghiệm. Cùng với những ẩn dụ và ý nghĩa, Heo Năm Móng sẽ là bước đi vững chắc để khẳng định chất lượng cho vũ trụ linh dị cũng như những tác phẩm tiếp theo sẽ xuất hiện trong tương lai."
                ]
            ]
        ],
        [
            'title' => 'Doraemon Nobita và Lâu Đài Dưới Đáy Biển: Mèo Ú Còn Lâu Mới Hết Thời!',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/review_doraemon_1.jpg',
            'excerpt' => 'Doraemon Movie 45 làm lại từ Doraemon: Nobita và Lâu Đài Dưới Đáy Biển (1983), chuyển thể từ truyện dài cùng tên của huyền thoại Fujiko F. Fujio...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Doraemon Movie 45 làm lại từ Doraemon: Nobita và Lâu Đài Dưới Đáy Biển (1983), chuyển thể từ truyện dài cùng tên của huyền thoại Fujiko F. Fujio. Nhóm bạn Nobita, Shizuka, Suneo và Jaian đang chia phe tranh cãi nên lên rừng hay xuống biển chơi hè thì Doraemon đưa ra giải pháp trọn vẹn: Họ sẽ tham quan những đỉnh núi dưới đáy đại dương. Để di chuyển ở đáy biển bao la, Doraemon sử dụng bảo bối Buggy - Chú xe hàng cũ giá rẻ hơi cáu kỉnh. Cuộc phiêu lưu vào lòng biển xanh sâu thẳm đưa nhóm Doraemon chạm trán cùng một nền văn minh xa lạ - Liên bang Mu. Họ là những con người đã tồn tại dưới đáy biển sâu hàng ngàn năm, chứng kiến bao thăng trầm của nhân loại trên mặt đất…"
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_doraemon_2.jpg',
                    'caption' => 'Thế giới đại dương lung linh, rực rỡ và trang phục mới mẻ của nhóm bạn'
                ],
                [
                    'type' => 'text',
                    'content' => "Doraemon The Movie: New Nobita And The Castle Of The Undersea Devil sử dụng màu phim tươi sáng, làm mới hẳn so với phiên bản cũ. Dù đang ở tận đáy biển sâu, nhờ vào bảo bối, nhóm bạn và khán giả được tham quan đáy đại dương sáng rõ như dưới ánh mặt trời. Những phim điện ảnh gần đây, ekip làm phim chăm chút nhiều cho thời trang nhóm. Đặc biệt, quần áo Suneo và Shizuka mặc đều đẹp tới mức khiến người xem phải trầm trồ. Bình cũ rượu cũ nhưng nêm nếm hương vị mới, Doraemon: Nobita và Lâu Đài Dưới Đáy Biển (Phiên Bản Mới) vẫn giữ nên phần khung sườn đã làm nên thành công những tập truyện dài: Nobita tốt bụng và nghĩa hiệp, Jaian dũng cảm, Shizuka là “sứ giả hòa bình” hóa giải mọi tranh cãi và dù nhát gan đến đâu, Suneo cũng không bỏ bạn bè. Dĩ nhiên, sao có thể thiếu chú mèo ú với chiếc túi đầy bảo bối thần kì luôn sẵn sàng giải cứu thế giới Doraemon. Ở phần phim mới, mối quan hệ giữa xe Buggy và Nobita được thêm thắt nhiều tình tiết dễ thương. Dẫu vậy, tình cảm mà Buggy-cưng dành cho Shizuka vẫn sâu đậm nhất. Là cô bé giàu lòng yêu thương, ngay từ đầu, Shizuka không đối xử với Buggy như một chiếc xe mà thật lòng xem cậu là bạn. Có thể nói, Shizuka – cô gái duy nhất trong nhóm là người tuyệt vời nhất… Nhiều độc giả Doraemon hẳn còn ấn tượng phần truyện ngắn khi Nobita và Shizuka hoán đổi. Cô bé Shizuka thoải mái leo cây, vận động, chẳng kém cậu bạn nào. Hay ở tập truyện dài Nobita Và Pho Tượng Thần Khổng Lồ, cô bé là người “gánh team” phút cuối. Doraemon: Nobita và Lâu Đài Dưới Đáy Biển (Phiên Bản Mới) cũng vậy. Giữa lúc nhóm đang đau đầu bó tay, Shizuka là người dũng cảm tiến lên, chấp nhận nguy hiểm để nhiệm vụ tiếp tục tiến hành. Một cô bé đáng yêu như thế, ai mà chẳng quý mến, kể cả trí tuệ nhân tạo Buggy tưởng chừng rất lạnh lùng."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_doraemon_3.jpg',
                    'caption' => 'Chiếc xe thông minh Buggy cùng tình bạn cảm động chạm tới trái tim'
                ],
                [
                    'type' => 'text',
                    'content' => "Nếu phiên bản cũ Lâu Đài Dưới Đáy Biển chú trọng vào biển xanh, giúp công chúng thêm nhiều kiến thức về thế giới đại dương thì phim mới đề cập nhiều đến trí tuệ nhân tạo. Khi vừa xuất hiện, Buggy lạnh lùng và cứng nhắc hơn bản cũ. Thậm chí, đôi lúc, Buggy-cưng mang lại cảm giác đáng sợ. Tuy nhiên, qua khoảng thời gian tiếp xúc nhiều với nhóm Doraemon, được bảo vệ, yêu thương, chứng kiến những quyết định khó hiểu nhưng nhân văn của con người, Buggy dần “hiểu” được tình cảm, hiểu được lời Nobita nói: “Ngay cả khi đã biết câu trả lời, tớ vẫn chọn theo hướng không chính xác. Chỉ cần trái tim mách bảo đó mới là đúng đắn.”"
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_doraemon_4.jpg',
                    'caption' => 'Chàng hiệp sĩ El dũng cảm từ liên bang Mu sát cánh cùng nhóm Doraemon'
                ],
                [
                    'type' => 'text',
                    'content' => "Bên cạnh Buggy-cưng, Doraemon The Movie: New Nobita And The Castle Of The Undersea Devil còn giới thiệu cho người hâm nhân vật mới cực ngầu và đẹp trai – đó là El từ liên bang Mu. Anh chàng gây ấn tượng không kém chú mèo robot Sonya ở phim chiếu rạp Doraemon: Nobita Và Vùng Đất Lý Tưởng Trên Bầu Trời. Ngoài tình yêu hòa bình và tính nhân văn, phim mới lồng thêm thông điệp bảo vệ môi trường biển đầy mạnh mẽ. Phân đoạn ngắn khi máy tìm kho báu tìm ra túi nylon ở vùng biển sâu vẫn đủ mạnh mẽ đánh động tất cả chúng ta về rác thải tồn tại dai dẳng dưới đáy đại dương. Đáng tiếc, đoạn cuối Doraemon The Movie: New Nobita And The Castle Of The Undersea Devil hơi nhanh. Phản diện Poseidon chưa có nhiều đất để phô diễn sự đáng sợ. Dẫu vậy, tình bạn và sự dũng cảm trong Doraemon luôn khiến người xem rơi nước mắt."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_doraemon_5.jpg',
                    'caption' => 'Cuộc chạm trán quái vật biển sâu và thông điệp bảo vệ môi trường đại dương'
                ],
                [
                    'type' => 'text',
                    'content' => "Theo thời gian, các độc giả và khán giả Doraemon ngày xưa dần lớn lên, Mèo Ú lại thu hút thêm lớp người hâm mộ mới. Vài tình tiết được bỏ bớt hoặc thêm vào cũng phụ thuộc quan điểm từng thế hệ. Tuy nhiên, cốt lõi “vũ trụ” Doraemon không bao giờ thay đổi – đó là luôn hướng một thế giới thật hạnh phúc, đong đầy tình yêu. Như cách gia đình Nobi yêu thương và bảo bọc chú mèo máy đến từ tương lai Doraemon như một đứa con thật sự!"
                ]
            ]
        ],
        [
            'title' => 'The Odyssey: Christopher Nolan Có Gì Để Tự Tin?',
            'genre' => 'Hành Động',
            'thumb' => 'assets/review_odyssey_1.jpg',
            'excerpt' => 'Hầu hết chúng ta đều đang tự hỏi, liệu những toan tính ở khâu chọn diễn viên gây rúng động có thành công? Christopher Nolan vô cùng tự tin vào The Odyssey...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Hầu hết chúng ta đều đang tự hỏi, liệu những toan tính ở khâu chọn diễn viên gây rúng động có thành công? Sẽ có rất nhiều tranh cãi nếu bắt khán giả chọn đâu là tác phẩm xuất sắc nhất của Christopher Nolan. Tuy nhiên, chắc chắn rằng, Oppenheimer đã đưa ông lên đỉnh cao danh vọng. Và cũng chắc chắn rằng, The Odyssey là tác phẩm gây tranh cãi nhất trước khi khởi chiếu. Christopher Nolan đã sở hữu hàng tá giải thưởng. Hai tương vàng Oscar 2024 giúp Nolan chạm đến mốc mọi đạo diễn đều mong muốn cho sự nghiệp. Tên tuổi vang dội toàn cầu, từ công chúng đến giới phê bình đều biết tiếng. Nolan chẳng cần những scandal hay tranh cãi để đánh bóng cho tác phẩm mới. Vậy tại sao ông lại quyết định táo bạo như thế? Ắt hẳn, Christopher Nolan vô cùng tự tin vào The Odyssey, tin rằng chất lượng phim sẽ dẹp tan mọi lời bàn tán."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_odyssey_2.jpg',
                    'caption' => 'Đạo diễn Christopher Nolan trực tiếp chỉ đạo đại cảnh chiến trường sử thi bằng máy quay IMAX'
                ],
                [
                    'type' => 'text',
                    'content' => "Vậy The Odyssey có gì? Trước hết, nội dung chuyển thể xuất sắc. The Odyssey lấy cảm hứng từ trường ca The Odyssey do Homer chấp bút. Sử thi huyền thoại này kể lại hành trình về nhà đầy chông gai của người anh hùng góp phần hạ thành Troy – Odysseus. Anh phải đối mặt người khổng lồ một mắt, phù thủy Circe, tiên nữ Calypso và kẻ thù hùng mạnh nhất – vị thần biển cả Poseidon. Ở quê nhà Itaca, hoàng hậu Penelope – vợ anh và con trai Telemachus cũng khó khăn đương đầu với đội ngũ 108 tên “cầu hôn là phụ, cướp ngôi là chính”. Độ thu hút không có gì bàn cãi. Thứ hai, The Odyssey chắc chắn sẽ là trải nghiệm mãn nhãn “mọt phim”. Chất lượng hình ảnh là điều hiếm gây tranh cãi trong các tác phẩm của Nolan. Với The Odyssey, niềm tin này càng được khẳng định vững chắc khi CEO IMAX Richard L. Gelfond tiết lộ Nolan sử dụng công nghệ IMAX chưa-từng-có. Tiêu tốn 250 triệu USD, The Odyssey là tác phẩm đắt giá nhất của Nolan. Riêng việc quay chụp dùng hết hơn 609 ngàn mét phim. May mắn thay (cho kinh phí đoàn phim), không máy quay IMAX nào bị hư hại lúc quay. Nolan còn nửa đùa nửa thật: “Tôi không phá hoại máy quay IMAX nào trong phim này cả. Tôi phá nhiều máy quay nhưng chúng đã sống sót ở The Odyssey. Mỗi máy quay IMAX trị giá tận 500 ngàn USD và ít nhất ba cái bị Nolan làm “tử nạn”. Christopher Nolan là nhà làm phim hăng hái sử dụng công nghệ IMAX vào phim chiếu rạp, khởi đầu bằng The Dark Knight. Với The Odyssey, Nolan thúc đẩy IMAX phát triển máy quay 70mm nhẹ hơn và chuyển động mượt hơn dòng trước. Và IMAX làm được, Nolan trở thành người đầu tiên trong lịch sử sử dụng máy, từ lúc khởi quay cho tới khi đóng máy. Chưa hết, việc Christopher Nolan thích quay phim “hàng thật giá thật” đã quá nổi tiếng. Ở Interstellar, ông trồng cả cánh đồng ngô thật để quay. Sang Tenet, Nolan mua luôn Boeing 747 rồi cho “thổi tung”. Tới Oppenheimer, vụ nổ Trinity được tái hiện ấn tượng mà chẳng hề dùng tới CGI. Lần này, người khổng lồ một mắt Cyclops lên phim bằng con rối khổng lồ cao đến 6m. Thứ ba, là diễn viên."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_odyssey_3.jpg',
                    'caption' => 'Matt Damon hóa thân thành người anh hùng Odysseus can trường và dày dạn kinh nghiệm'
                ],
                [
                    'type' => 'text',
                    'content' => "Phim tập hợp được dàn diễn viên thực lực. Matt Damon – ba đề cử Oscar hạng mục diễn xuất, năng lực không có điểm nào bàn cãi. Độ ăn ý cũng chẳng cần nghi ngờ bởi Matt Damon đã cộng tác cùng Christopher Nolan đến phim thứ ba, trước đó chính là hai bom tấn cực kì thành công - Interstellar và Oppenheimer. Để vào vai người hùng xứ Itaca, ngôi sao 56 tuổi đã rèn luyện rất nhiều. Tuy nhiên, thử thách “khá là căng” cho Matt là việc Nolan bắt anh phải nuôi bộ râu rậm trong khi anh là người hiếm để râu xưa nay. The Odyssey đánh dấu lần cộng tác thứ ba giữa Anne Hathaway và Christopher Nolan, sau The Dark Knight Rises và Interstellar. Vai diễn nàng Penelope chung thủy chờ chồng nhưng vẫn đủ mạnh mẽ cứng rắn để đối đầu lũ cầu hôn hung bạo sẽ là dấu ấn rực rỡ cho sự nghiệp của cô cũng như là cơ hội lớn để vào danh sách đề cử Oscar năm 2027. Robert Pattinson tái hợp cùng Christopher Nolan bằng vai phản diện Antinous. Nham hiểm, thông minh, tàn nhẫn… Hắn là thủ lĩnh những tên cầu hôn, ép Penelope phải tái giá và tiếm quyền Itaca. Nhiều năm liền sống dưới cái bóng Người Nhện, Tom Holland đang đứng trước bước ngoặt lột xác cực lớn khi tham gia The Odyssey. Telemachus – con trai Odysseus là một thiếu niên nhiệt huyết, dũng cảm và can trường không khác gì người cha vĩ đại. Vai diễn có thể coi là đo ni đóng giày là cơ hội khó thể tốt hơn cho ngôi sao nhí từng làm khán giả toàn cầu thổn thức với The Impossible."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_odyssey_4.jpg',
                    'caption' => 'Cuộc đối đầu kịch tính và phản ứng hóa học bùng nổ giữa Robert Pattinson và Tom Holland'
                ],
                [
                    'type' => 'text',
                    'content' => "Chỉ mới xuất hiện vài giây nhưng vẻ ngoài “trai hư”, “trai ngoan” cùng “phản ứng hóa học” giữa Robert Pattinson và Tom Holland đã bùng nổ mạng xã hội. Ngoài những cái tên chủ chốt này, The Odyssey còn quy tụ dàn sao lấp lánh đủ khiến công chúng phải lao ra rạp chiếu phim ngay khi nghe tên như Charlize Theron, Zendaya,  Mia Goth, Benny Safdie, Jon Bernthal, Elliot Page… Dĩ nhiên, sao bỏ qua cái tên gây tranh cãi bậc nhất - Lupita Nyong'o. Tính đến hiện tại, lựa chọn Lupita diễn Helen và Clytemnestra chắc chắn là quyết định gây tranh cãi nhất của Christopher Nolan cũng như quyết định nhận vai tranh cãi nhất của ngôi sao từng đoạt Oscar Nữ phụ xuất sắc nhất năm 2014. Tuy nhiên, với bề dày sự nghiệp cả hai, người hâm mộ có quyền tin tưởng rằng họ sẽ không vì tạo tranh cãi mà bỏ đi chất lượng tác phẩm. Cuối cùng, lí do lớn nhất khiến khán giả chọn xem phim Christopher Nolan thực hiện còn gì khác ngoài việc đó là phim của Christopher Nolan. Từ Memento tới Oppenheimer, dù phong độ chẳng phải lúc nào cũng đỉnh cao nhưng phim “dán nhãn” Christopher Nolan chưa bao giờ kém hấp dẫn. Cái tên Nolan nổi tiếng toàn cầu vì bản thân nó chứ không cần phụ thuộc vào ngôi sao. Chính vì thế, dù tranh cãi thế nào, công chúng vẫn đang đếm từng ngày chờ ra rạp thưởng thức bom tấn được mong chờ hàng đầu 2026."
                ]
            ]
        ],
        [
            'title' => 'Moana: Hành Trình Hấp Dẫn Đậm Chất Mùa Hè',
            'genre' => 'Hành Động',
            'thumb' => 'assets/review_moana_1.jpg',
            'excerpt' => 'Cũng như bản hoạt hình trước đây, Moana theo chân cô nàng Moana trong hành trình đi theo tiếng gọi của đại dương...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Cũng như bản hoạt hình trước đây, Moana theo chân cô nàng Moana trong hành trình đi theo tiếng gọi của đại dương. Xứ mệnh của cô bé là đi tìm Á Thần Maui dẫn anh đem trả lại trái tim của Te fiti, vật từng bị anh đánh cắp để khai thác sức mạnh. Thế nhưng, cả 2 phải đối mặt với nhiều trông gai, đặc biệt là con quái vật Te Ka, kẻ từng đánh bại Maui khiến anh đánh mất chiếc móc của mình. Liệu họ có thể hoàn thành xứ mệnh? Có thể xem đây là một trong những bản live-action tôn trọng nguyên tác nhất của nhà Chuột từ trước đến nay. Tôn trọng từ cốt truyện, diễn biến đến cả nhân vật. Thực sự phải dành lời khen rất nhiều cho việc casting lần này vì mọi nhân vật đều như từ nguyên tác bước ra. Ngoài The Rock Dwayne Johnson thủ vai chính nhân vật anh từng lồng tiếng là Maui, cô bé Moana cũng tựa như những gì mà khán giả có thể tưởng tượng. Điều này khẳng định Disney không hề yếu trong việc làm live-action, chỉ là họ có thật sự nghiêm túc hay không."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_moana_2.jpg',
                    'caption' => 'Khung cảnh đại dương bao la và hành trình vượt sóng khẳng định bản thân của Moana'
                ],
                [
                    'type' => 'text',
                    'content' => "Câu chuyện Moana lần này cũng không khác gì bản gốc, từng đứng trong hành top những bộ phim hoạt hình có điểm cà chua tươi nhất Rotten Tomatoes với 95%, thế nên việc phá hỏng một tác phẩm như thế là điều rất khó để chấp nhận. May mắn là lần này Disney đã chịu rút kinh nghiệm sau nhiều lần bị khán giả quay lưng, bộ phim mới vẫn mang đến cảm xúc như 10 năm trước đây nhưng chân thật hơn. Hành trình của Moana không chỉ là hành trình giải cứu người dân trên hòn đảo thân yêu, mà còn là hành trình khẳng định bản thân. Dù không quá gay gắt, nhưng trưởng làng aka người cha của Moana vẫn hướng cô đến một khuôn để trở thành người kế vị tiếp theo. Dù trong lòng rất muốn ra khơi để chiêm ngưỡng vẻ đẹp của đại dương, cô vẫn phải ngoan ngoan để không phụ lòng đấng sinh thành. May mắn là bà nội của cô vẫn luôn ủng hộ ngay cả việc Moana thích hay việc trái với những điều cô bé muốn làm. Người bà như một nguồn sáng để dẫn đường cho cuộc hành trình tìm thấy chính mình."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_moana_3.jpg',
                    'caption' => 'Tình bạn đáng yêu bên chú lợn Pua và những bài học nhân văn sâu sắc'
                ],
                [
                    'type' => 'text',
                    'content' => "Chuyện phim hay cũng đâu đó nói về các hủ tục cần bị loại bỏ của nhiều dân tộc. Đôi khi việc tiếp nhận những cái mới hay bước ra khỏi vùng an toàn vẫn là điều tốt để mọi thứ phát triển lên. Moana dùng những điều tưởng chừng như đơn giản lại xoáy sâu vào vấn đề mà nhiều hơi đang mắc phải. Cùng với đó, việc Maui là bán thần, chỉ có chiếc móc mới có được sức mạnh thì cũng ngầm khẳng định thần thánh cũng chỉ là thứ con người dựng lên, bất kỳ ai cũng có thể làm thần thánh nếu có lòng quả cảm, chấp nhận làm những việc không ai dám làm. Những bài hát trong bản hoạt hình cũng được đem lên bản live action, có đâu đó những cải tiến nhưng vẫn mang đến màu sắc không thể trộn lẫn vào đâu được. Không những thế, các phân cảnh tưởng chừng như chỉ có thể làm ở hoạt hình cũng được các nhà làm phim bê y nguyên vào phim mới. Điều này làm sống dậy bao kỷ niệm cho những ai đã từng chìm đắm và mê mẩn thế giới đẹp rạng ngời mà Moana mang lại. Một điều có thể gây tranh cãi của Moana là mảng CGI của phim, có nhiều phân đoạn có phần hơi không được vừa mắt lắm vì gần như ‘screen-by-screen’ với bản hoạt hình. Có những thứ hoạt hình làm thì dễ nhưng để đưa lên phim thật sự rất khó. Bù lại, nhà Chuột đã đầu tư hết mình cho những bản nhạc kịch, để những màn nhảy múa uốn lượn trên phim đều rất hấp dẫn và cuốn hút người xem."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_moana_4.jpg',
                    'caption' => 'The Rock Dwayne Johnson tái xuất đầy ấn tượng trong hình tượng Á thần Maui'
                ],
                [
                    'type' => 'text',
                    'content' => "Sau khi nhận nhiều sự tiêu cực vì những phát ngôn của bản thân, The Rock dần không được lòng khán giả. Tuy nhiên, khả năng diễn xuất của anh vẫn được bảo chứng. Á thần Maui từng được lấy hình tượng từ anh, thế nên việc hóa thân vào chính mình trong Moana không làm khó được chàng diễn viên lực lưỡng. Với bản hoạt hình, Maui có phần dễ thương và nhận được nhiều thiện cảm hơn thì Maui bản live action lại có chút gì đó giống Á thần thực thụ hơn. Giọng nói thì vẫn ở đó nhưng Maui lần này có vẻ hơi khác, Dwayne Johnson đã làm mới lại hình tượng của một vị thần. Catherine Laga'aia lại có vóc dàng cùng khuôn mặt tựa như Moana bản hoạt hình, diễn xuất cùng giọng hát của nữ diên viên trẻ thực sự đã chinh phục được khán giả. Dù có đôi chỗ biểu cảm hơi cứng, thế nhưng sự hợp vai của Catherine không thể bàn cãi. Các nhân vật còn lại trong phim cũng mang đến hình ảnh rất hoạt hình, không phải như những con rối chỉ biết nhảy múa, họ dường như làm sống lên được thứ tưởng chừng chỉ có thể làm bằng máy móc."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_moana_5.jpg',
                    'caption' => 'Những màn ca vũ rực rỡ sắc màu văn hóa truyền thống đảo Motunui'
                ],
                [
                    'type' => 'text',
                    'content' => "Hình ảnh tươi mát cùng đại dương đẹp rạng ngời của Moana đậm chất mùa hè, bộ phim sẽ hoàn toàn phù hợp với những người đang thiếu vitamin sea. Đây sẽ là lựa chọn không thể thiếu để đánh bay cái nóng tại rạp chiếu phim."
                ]
            ]
        ],
        [
            'title' => 'Hoppers: Đưa Khán Giả Về Với Pixar Trở Lại Thời Hoàng Kim',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/review_hoppers_1.jpg',
            'excerpt' => 'Hoppers xoay quanh Mabel, một cô gái yêu động vật, vô tình tiếp cận công nghệ cho phép chuyển ý thức của con người vào cơ thể động vật...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Hoppers xoay quanh Mabel, một cô gái yêu động vật, vô tình tiếp cận công nghệ cho phép chuyển ý thức của con người vào cơ thể động vật. Nhờ đó, Mabel nhảy vào thế giời tự nhiên dưới hình dạng một con hải ly và có thể giao tiếp trực tiếp với các loài khác. Trong hành trình này, cô dần khám phá ra cách các loài động vật nhìn con người, đồng thời phát hiện những mối nguy đang đe dọa môi trường sống của chúng. Tận dụng công nghệ 'Nhảy', Mabel đã trở thành cầu nối, mang lại cuộc sống cân bằng cho cả động vật và con người. Như đã nói ở trên, điểm sáng của Hoppers như những phim thời hàng kim của Pixar đó chính là kịch bản. Mang đến một câu chuyện tương đối mới lạ, vẫn như mọi khi con người muốn giao tiếp với động vật nhưng bằng cách hoàn toàn khác. Không còn là cỗ máy cố gắng giải thích tiếng kêu của động vật hay diễn tả ngôn ngữ, Hoppers mang đến một nghiên cứu có thể truyền sóng não của con người vào một chú động vật máy qua tác động được gọi là \"cú nhảy\". Không những mang trong mình cơ thể của động vật, nghiên cứu này còn giúp người sử dụng mọi kĩ năng cũng như hiểu được tiếng kêu của gần như mọi loài động vật. Nếu như thấy quen quen, thì đúng rồi đó, thế giời điện ảnh chúng ta có Avatar, thế giới hoạt hình chúng ta cũng đã có một Hoppers."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hoppers_2.jpg',
                    'caption' => 'Cô bé Mabel trong phòng thí nghiệm với công nghệ truyền ý thức đột phá'
                ],
                [
                    'type' => 'text',
                    'content' => "Nhân vật chính là cô bé Mabel, có một niềm yêu thích đặc biệt với các loài động vật. Cô còn được bà ngoại dẫn dắt hòa mình vào thiên nhiên từ khi còn rất nhỏ, từ đó nảy sinh một liên kết vô hình giữa cô bé với môi trường sống của các loài động vật. Khi con người nhúng tay vào tàn phá thiên nhiên bằng những công trình to lớn, môi trường sống của các loài khác cũng dần bị ảnh hưởng làm Mabel không thể ngồi yên được. Mượn câu chuyện của Mabel, Hoppers đâm thẳng vào mọi thứ đang diến ra trong thực tế. Bộ phim chiếu rạp dành cho trẻ thơ nhưng mang đến khá nhiều \"vấn đề\" nhức nhối đang hiện hữu trong chính thế giới của chúng ta. Thế giới của các loài động vật hiện ra trong phim hay cũng theo một hướng vô cùng thú vị. Không đơn thuần chỉ là những loài động vật vô tri, chúng có hẳn một hệ thống hoạt động riêng biệt, thậm chí còn có cả vua đại diện cho từng cá thể loài. Hoppers cũng có cách giới thiệu về từng loài khá cuốn hút, khiến không chỉ những bạn nhỏ mà những người từng là con nít chắc hẳn sẽ rất thích thú."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hoppers_3.jpg',
                    'caption' => 'Hệ thống xã hội các loài động vật được xây dựng độc đáo, hài hước và cuốn hút'
                ],
                [
                    'type' => 'text',
                    'content' => "Phim mới cũng mang tới những giây phút hài hước hết sức tự nhiên. Mảng miếng gây cười của Hoppers rất thông minh, dẫn dắt người xem đến những tình tiết vô cùng ‘khó đỡ’ nhưng không kém phần duyên dáng. Chưa hết, sẽ có những phân đoạn phim mà khán giả thật sự không thể nghĩ tới nó sẽ diễn ra, hài hước đến mức phải bật cười vô tay trong vô thức. Thực sự là một trải nghiệm khá đáng nhớ trong rạp chiếu phim. Hoppers có thể xem là một trong những bộ phim hay đáng yêu nhất từng được làm ra của Pixar. Điểm nhìn của nhân vật ở những chú hải ly, ngoài đời thật, hải ly cũng được xem là loài động vật khá đáng yêu, dễ thương với những hành động chăm chỉ đắp đê vô cùng chữa lành. Hoppers đã vác nguyên bản vào tác phẩm từ ngoại hình tròn trịa, hành động đến tính cách đặc trưng, người xem sẽ phải \"ỏỏỏ\" không ít lần vì độ đáng yêu. Âm thanh trong phim cũng góp phần không ít vào sự dễ chịu mà tác phẩm mang lại."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hoppers_4.jpg',
                    'caption' => 'Tạo hình hải ly và muông thú tròn trịa, siêu đáng yêu và chữa lành tâm hồn'
                ],
                [
                    'type' => 'text',
                    'content' => "Nếu trước đây, Pixar mang đến một Wall-E cũng nói về môi trường sống nhưng bằng một cách thực tế đến phũ phàng, hay sát hơn là The Wild Robot với một câu chuyện thiên nhiên đan xen tình cảm thì Hoppers đã dung hòa được mọi thứ. Dù không mang đến câu chuyện tình yêu đáng yêu giữa robot với nhau hay tình mẹ giữa robot cùng sinh vật sống, tác phẩm lại mang đến một tình bạn hết sức bền đẹp. Thứ tình bạn xuất phát bằng trái tim, bằng sự tin tưởng giữa động vật và con người. Phim chiếu rạp nêu ra một thông điệp gần gũi là ai cũng có bản tính tốt trong mình, hay nói rõ hơn là 'nhân tri sơ, tính bản thiện' trong Phật giáo. Tuy nhiên, nếu như một cá thể không được sống trong môi trường giáo dục tử tế, họ sẽ trở nên biến chất. Điển hình cho vấn đề này là Young Titus (Hoàng tử côn trùng) - lên ngôi sau khi Mabel vô tình đập chết Nữ hoàng côn trùng. Cậu có một người mẹ cực đoan, một người có tư duy khá méo mó khiến cậu ảnh hưởng ít nhiều và gián tiếp biến cậu thành vấn đề của toàn bộ phim. Hoppers đã 'nhắc khéo' phụ huynh về tầm quan trọng của cha mẹ trong quá trình trưởng thành của con cái."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_hoppers_5.jpg',
                    'caption' => 'Cuộc phiêu lưu kịch tính cùng thông điệp giáo dục gia đình sâu sắc'
                ],
                [
                    'type' => 'text',
                    'content' => "Hoppers có thể xếp vào hàng những bộ phim hay nhất của Pixar, đây chắc hẳn là bước tiến rõ rệt để khẳng định lại được vị thế của hãng trên thị trường. Nếu quá nhớ cảm giác của những Up, Cars hay A Bug's Life,.. thì Hoppers sẽ là lựa chọn không thể nào phù hợp hơn ở thời điểm hiện tại."
                ]
            ]
        ],
        [
            'title' => 'Anh Hùng: Thái Hòa Quá Xuất Sắc!',
            'genre' => 'Tình Cảm',
            'thumb' => 'assets/review_anhhung_1.jpg',
            'excerpt' => 'Hùng là tài xế taxi nghèo. Vợ mất sớm, anh đang gồng mình nuôi hai cô con gái Hân và My tuổi ăn tuổi học...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Hùng là tài xế taxi nghèo. Vợ mất sớm, anh đang gồng mình nuôi hai cô con gái Hân và My tuổi ăn tuổi học. Bất hạnh thay, đứa con gái nhỏ bị bệnh nan y, cần đến tiền tỷ chữa trị. Dù Hùng chạy vạy khắp nơi, Hân phải bớt thời gian học để livestream bán hàng kiếm từng đồng, số tiền họ gom góp được như muối bỏ bể. Bước đường cùng, Hùng nảy ra ý định lừa đảo từ thiện… Tân binh ở giới điện ảnh nhưng đạo diễn Anh Hùng – Võ Thạch Thảo vốn là cái tên ăn khách ở mảng truyền hình với hai tác phẩm tầm “quốc dân” – Gạo Nếp Gạo Tẻ và Cây Táo Nở Hoa. “Chân ướt chân ráo” dấn thân vào thị trường phim chiếu rạp, tuy còn nhiều bỡ ngỡ nhưng Võ Thạch Thảo vẫn chứng tỏ bản lĩnh và kinh nghiệm 20 năm làm nghề. Đạo diễn và ekip làm phim tỉ mỉ thiết kế, tạo nên không gian gia đình ấm áp cho ba cha con Hùng. Nhà bà Tím (NSƯT Lê Thiện) – bối cảnh mấu chốt được tái hiện hết sức chân thật. Đến cả tiệm tóc của cô hàng xóm Thu (Hồng Ánh) cũng lên hình vô cùng chỉn chu. Dẫu đa số thực hiện trong nhà, Anh Hùng vẫn là bài toán khó cho ekip khi có đại cảnh cháy nổ hoành tráng cùng phân đoạn dài vai chính Hùng phải tập luyện leo nhà cao tầng. Dù gặp sự cố kẹt dây lúc đu người trên không nhưng nhờ công tác chuẩn bị chu đáo, cẩn thận và tâm huyết, các cảnh quay mang tính thử thách cao đều đã hoàn thành tốt đẹp."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_anhhung_2.png',
                    'caption' => 'Khoảnh khắc bình dị ấm áp của ba cha con Hùng trong căn nhà nhỏ đơn sơ'
                ],
                [
                    'type' => 'text',
                    'content' => "Cháy nổ là tình tiết quan trọng nhưng xoáy sâu tâm lí con người, tình cảm gia đình và tình thương giữa những người xa lạ mới là nội dung chính Anh Hùng. Nhiều phân đoạn giằng xé nội tâm, khiến khán giả rơi vào trầm tư tự hỏi và rơm rớm theo nhân vật. Tuy nửa đầu hơi dài dòng và dễ gây xao nhãng, nửa sau Anh Hùng với hàng loạt tình tiết lấy nước mắt, đủ khiến người xem khóc trôi rạp chiếu phim."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_anhhung_3.png',
                    'caption' => 'Hùng cùng bước đường cùng và những áp lực nghẹt thở bủa vây cuộc sống'
                ],
                [
                    'type' => 'text',
                    'content' => "Lần đầu tham gia đường đua điện ảnh, lại dấn thân “chinh chiến” dịp lễ đầy cam go, cạnh tranh loạt đối thủ sừng sỏ, đạo diễn Võ Thạch Thảo khẳng định: \"Nói không áp lực thì không đúng nhưng trước khi nghĩ đến doanh thu, tôi muốn làm một phim thật tốt đã. Ở thời điểm này, tôi nghĩ mình đã hoàn thành trách nhiệm những người đã tin tưởng tôi. Còn về doanh thu, tôi biết đây là một mùa phim rất cạnh tranh. Tôi hy vọng sự sôi động này sẽ giúp điện ảnh Việt Nam phát triển hơn và phim nào cũng sẽ có cơ hội thành công. Điều quan trọng nhất vẫn là tình yêu thương của khán giả.\" Có thể nói, ngoài Thái Hòa, hiếm nam diễn viên Việt Nam nào hiện nay đủ sức thể hiện vai diễn nặng kí như Hùng. “Kẻ lừa đảo tiền tỷ” đầy cảnh quay khó trải suốt 122 phút phim, quá nhiều cung bậc cảm xúc. Hi vọng, khốn cùng, đau đớn thương con, hối hận, xấu hổ… Có lúc hận đời và cũng có khoảnh khắc cảm ơn cuộc đời… Với sự nổi lên của hàng loạt ngôi sao mới, Thái Hòa đâu còn là ông hoàng phòng vé độc tôn như giai đoạn Để Mai Tính, Tèo Em, Quả Tim Máu… làm mưa làm gió. Tuy nhiên, chưa bao giờ Thái Hòa khiến công chúng phải nghi ngờ khả năng diễn xuất. Trên hết, anh hết sức kính nghiệp, nhận vai thì hết mình cho nhân vật. Chỉ riêng cảnh cõng NSƯT Lê Thiện đã quay mất 4-5 ngày nhưng Thái Hòa chẳng hề cảm thấy đó là việc khó. Theo anh, chịu cực về thể lực là chuyện dễ nhất với diễn viên. \"Tôi không đảm bảo phim nào có mình tham gia là sẽ thành công. Trước đây tôi từng có phim rất đông khán giả nhưng cũng có những phim không được đón nhận và vẫn lỗ như thường. Khi tham gia Anh Hùng, điều tôi quan tâm không phải là chuyện chắc chắn thành công hay không mà là tôi đang góp mặt trong một phim có đề tài mới mẻ, có ý nghĩa xã hội. Tôi thấy việc tham gia những dự án như vậy cũng là một phần công việc của người làm phim Việt Nam.\""
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_anhhung_4.jpg',
                    'caption' => 'Chuyến xe taxi chở đầy giông bão và tình yêu thương con vô bờ bến'
                ],
                [
                    'type' => 'text',
                    'content' => "Từng vượt qua cả trăm ứng cử viên để trở thành nữ chính Út Lan: Oán Linh Giữ Của, Phương Thanh thể hiện nhân vật Hân – con gái Hùng. Cô bé vừa chớm trưởng thành đang gồng gánh lực tâm lý quá lớn, vừa lo cho cha vừa lo cho em. Sở hữu khuôn mặt điện ảnh và đôi mắt biết diễn, Phương Thanh vào vai rất ngọt. Diễn tay đôi bên cạnh Thái Hòa – đàn anh hơn mình hàng chục năm kinh nghiệm, Phương Thanh không hề bị khớp."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_anhhung_5.jpg',
                    'caption' => 'Thái Hòa nghẹn ngào trong vòng tay con gái với diễn xuất bùng nổ cảm xúc'
                ],
                [
                    'type' => 'text',
                    'content' => "Anh Hùng sở hữu dàn diễn viên đồng đều. Võ Tấn Phát, Đoàn Thế Vinh, Hồng Ánh, NSƯT Lê Thiện, Hoàng Minh Triết… mỗi người một vẻ. Đặc biệt, NSƯT Lê Thiện khiến công chúng vô cùng nể phục khi thực hiện cảnh quay đầy nguy hiểm ở tuổi 80. Chưa đào quá sâu đề tài “lừa đảo từ thiện”, Anh Hùng chọn lối nhấn mạnh vào tình cảm gia đình, rằng cha mẹ chắc chắn làm những việc khó tin vì con cái. Như Thái Hòa đã chia sẻ: \"Nếu tôi là nhân vật người cha trong Anh Hùng thì tôi sẽ không quan tâm đến bản thân. Nếu thật sự có đứa con như vậy, trong hoàn cảnh thì việc hy sinh danh dự đối với tôi nhỏ lắm.\" Xã hội coi anh Hùng là loại người nào không quan trọng. Anh chỉ cần trong mắt con gái, mình là “Anh Hùng”. Phim mới Anh Hùng đang chiếu tại các rạp chiếu phim toàn quốc."
                ]
            ]
        ],
        [
            'title' => 'Backrooms: Quỷ Dị, Méo Mó Và Đầy Rẫy Nguy Hiểm',
            'genre' => 'Khoa Học Viễn Tưởng',
            'thumb' => 'assets/review_backrooms_1.jpg',
            'excerpt' => 'Backrooms theo chân một chủ cửa hàng nội thất có tên là Clark bị mắc phải chứng bệnh tâm lý sau sự ra đi của người vợ...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Backrooms theo chân một chủ cửa hàng nội thất có tên là Clark bị mắc phải chứng bệnh tâm lý sau sự ra đi của người vợ. Clark theo khám một thời gian khá dài với bác sĩ tâm lý Mary – người được biết là cũng có ám ảnh tâm lý về đứa con gái. Sau nhiều ngày chật vật với hệ thống điện, Clark vô tình phát hiện một cánh cổng dẫn đến một thực tại khác ngay dưới tầng hầm cửa hàng của mình. Tuy nhiên, thực tại này chỉ toàn là những văn phòng trống nối đuôi nhau như một mê cung không hồi kết, và xuất hiện những thứ vô cùng kì quặc. Clark tìm đến người bạn duy nhất là Mary để tiết lộ phát hiện nhưng cô chỉ nghĩ bệnh tâm lý của anh ngày càng nặng. Sau một thời gian, Clark đột nhiên biến mất, Mary đi đến cửa hàng của anh và phát hiện cánh cổng cùng nhiều nghiên cứu của Clark về chiều không gian kia. Liệu mọi chuyện sẽ ra sao? Chuyện gì đã xảy ra với Clark?"
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_backrooms_2.jpg',
                    'caption' => 'Cánh cổng dẫn vào mê cung văn phòng vô tận và cảm giác rợn ngợp của liminal space'
                ],
                [
                    'type' => 'text',
                    'content' => "Mượn đề tài về ám ảnh tâm lý của các nhân vật, Backrooms đã mang đến một lối dẫn chuyện hết sức mới lạ. Những nhân vật trong phim hay đều không bình thường theo nhiều góc độ riêng, cũng như cái cách mà Backrooms được nêu ra. Những hình ảnh ban đầu của Backrooms được biết đến qua một tấm hình với không gian tạm hiểu là liminal space. Liminal Space là không gian chuyển giao giữa các khu vực, ví dụ như hành lang, lối thoát hiểm, bãi giữ xe,... Những nơi này vào thời điểm trống vắng sẽ tạo cảm giác hơi lạnh, rợn ngợp, thậm chí không thực. Cảm giác như nếu ra đi vào khu vực đó thì sẽ qua một chiều không gian khác, một thực tại khác. Không gian vừa lạ vừa quen của Backrooms khiến nhiều người có cảm giác vô cùng bất an, từ đó sản sinh ra truyên thuyết đô thị này thông qua một bài đăng trên diễn đàn 4chan. Những dòng miêu tả có phần bí ẩn hơi rợn người thôi thúc sự tò mò của khán giả trên mạng xã hội, vô vàn những giả thuyết cùng nhưng câu chuyện được đặt ra khiến Backrooms dần trở thành creepypasta nổi tiếng nhất nhì internet thời điểm hiện tại."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_backrooms_3.jpg',
                    'caption' => 'Những căn phòng vàng quỷ dị nơi các đồ vật và bàn ghế chất đống kỳ quặc'
                ],
                [
                    'type' => 'text',
                    'content' => "Quay lại với phim chiếu rạp, theo như cái tên cùng những gì diễn ra, để dễ hiểu và nắm bắt tốt hơn thì điều đầu tiên khán giả cảm nhận là nhân vật chính của phim không phải Clark hay Mary mà chính là Backrooms. Backrooms hiện lên trong phim là một thực thể quái dị, có thể tận dụng tổn thương tâm lý để dẫn dụ con mồi bước vào thế giới này. Bộ phim mới không được lòng nhiều khán giả không phải vì sự khó hiểu mà còn vì bộ phim không mang đến chính xác những gì đạo diễn Kane Pixels từng làm về Backrooms trên Youtube hay những sản phẩm game trước đây. Trên tinh thần mọi thứ về Backrooms đều là giả thuyết, thì không loại trừ khả năng Backrooms cũng là một thực thể bí ẩn xuất hiện ở đâu đó ngoài thực tại như Chú Hề Ma Quái IT hay thế giới Upside Down của Stranger Things."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_backrooms_4.jpg',
                    'caption' => 'Thước phim analog rùng rợn hé lộ dấu vết của những sinh vật bí ẩn trong Backrooms'
                ],
                [
                    'type' => 'text',
                    'content' => "Từng có một giả thuyết khá hay ho nói về Backrooms không hẳn là một địa điểm hay một chiều không gian song song mà chính là một sinh vật sống tồn tại nằm ngoài các định luật vật lý của con người. Các hiện tượng noclip được dẫn vào Backrooms thực chất là những cái miệng không đáy kéo con mồi vào bên trong cơ thể sinh vật này. Những con quái vật (entity) giống như hệ miễn dịch giúp Backrooms hấp thụ cũng như đào thải con mồi một cách dễ dàng hơn. Điều đáng sợ nhất không phải những con quái vật vì có thể chạy trốn khỏi nó, nhưng nếu những bức tường xung quanh, ánh đèn trên đầu, tấm thảm dưới chân và toàn bộ hành lang trước mặt đều là sinh vật sống đang quan sát bạn thì nó còn ám ảnh hơn bất kỳ loại quái vật nào. Đạo diễn Kane Parsons rất có thể đã dựa vào giả thuyết này để xây dựng tiền đề cho thế giới Backrooms. Khi về với Việt Nam, cái tên Thực Thể Quỷ Quyệt càng củng cố điều này. Về mặt con người, Backrooms mang đến một nỗi ám ảnh khá mơ hồ trong người mỗi cá thể. Không phải những tội ác hay hành động sai trái, Backrooms đánh sâu vào trong những dằn vặt và tổn thương tâm lý. Có một phân cảnh thể hiện khá rõ rệt điều này chính là cảnh quay qua những tầng của Backrooms về ngôi nhà của Mary. Càng về sau, đồ vật càng bị hút vào bức tường, hình dạng dần trở nên méo mó vô định, cũng như cách mà tâm lý con người hoạt động: có thể con người không còn nhớ chính xác những gì xảy ra nhưng tổn thương tâm lý vẫn luôn ở đó khó có thể xóa nhòa."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_backrooms_5.jpg',
                    'caption' => 'Nỗi kinh hoàng tột độ khi không gian méo mó nuốt chửng tâm lý con người'
                ],
                [
                    'type' => 'text',
                    'content' => "Backrooms trong phim cũng được giải thích như cái cách một người không hiểu rõ về nó và đang mô phỏng lại những gì họ nhìn thấy cho một người khác. Nhiều khả năng Backrooms đang cố mô phỏng thế giới tự nhiên làm con mồi trở nên mất cảnh giác để rồi lún sâu hơn như cách mà Clark đã chìm đắm. Tất cả đều là giả thuyết và có thể sai, nhưng một sự thật không thể chối cãi là Backrooms không thân thiện với con người. Phần hình ảnh của Backrooms gây được ấn tượng khá mạnh trong lòng nhiều khán giả. Dù không thật sự hiểu chuyện gì đang xảy ra, nhưng phim chiếu rạp đã mang đến một thế giới khó có thể rời mắt. Dù đa phần là những không gian liminal, phim vẫn đủ sức gợi mọi giác quan. Vừa đẹp đến mức siêu lòng, vừa bí bách khó tả cộng hưởng cùng không khí và sự bí ẩn, Backrooms dường như là một không gian khiến ai cũng tò mò không nguôi. Nhạc phim cũng mang đến sự ma mị khó tả, nhất là nó đến từ nhà soạn nhạc The Caretaker – người có nhiều kinh nghiệm sản xuất những bản nhạc gây ám ảnh.\n\nMang đến khán giả góc nhìn toàn diện về truyền thuyết đô thị nổi tiếng thế nên Backrooms không tránh khỏi những bất cập không đáng có về cách truyền tải hay nội dung khó hiểu, thế nhưng Backrooms vẫn là tác phẩm rất đáng để trải nghiệm. Bộ phim mới thật sự đang định hình lại cách mà Hollywood nhìn nhận về phim kinh dị."
                ]
            ]
        ],
        [
            'title' => 'Phí Phông Quỷ Máu Rừng Thiêng: Con Người Đáng Sợ Hơn Quỷ Dữ?',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/review_phiphong_1.jpg',
            'excerpt' => 'Tương truyền, Phí Phông là một thực thể có hình hài giống hệt con người. Chúng mang diện mạo của một người phụ nữ xinh đẹp...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Tương truyền, Phí Phông là một thực thể có hình hài giống hệt con người. Chúng mang diện mạo của một người phụ nữ xinh đẹp, có khả năng biến hóa thành bất kỳ ai mà chúng muốn. Chúng ăn các loài thú cho đến khi không còn gì để ăn thì có thể ăn cả con người. Đặc biệt, Phí Phông có thể di truyền sang con gái của mình để duy trì giống loài."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_phiphong_2.jpg',
                    'caption' => 'Kiều Minh Tuấn hóa thân thành thầy pháp Còn với quyết tâm diệt trừ ma quỷ cứu người'
                ],
                [
                    'type' => 'text',
                    'content' => "Phí Phông: Quỷ Máu Rừng Thiêng mở màn bằng truyền thuyết trên khi đề cập đến Phí Phông tượng trưng cho loài quỷ khát máu. Có lẽ nó đã gieo rắc tai họa cho đồng bào trên bản nên họ đã mời bà pháp Huỳnh tới để trấn yểm. Đáng tiếc bà Huỳnh thất bại, cả thầy mo theo hỗ trợ cũng vong mạng, thế là cả bản chỉ còn trông chờ vào hai người con của Huỳnh. Còn – cậu con cả của Huỳnh dắt theo em gái của mình là Dương vượt vạn dặm xa xôi để đến bản cứu mẹ. Dương có đôi mắt nhìn thấu người cõi âm, Còn là pháp sư được chân truyền từ Huỳnh. Hai anh em tuy không tệ về nghiệp vụ nhưng hiểu biết của họ đối với Phí Phông là con số 0 tròn trĩnh. Để khám phá ra sự thật về Phí Phông và câu chuyện Phí Phông ăn thịt người năm xưa, Còn lẫn Dương đã có những trải nghiệm kinh hoàng tại bản. Kể từ đây, Phí Phông cũng lộ diện và hé lộ tất cả. Điện ảnh Việt những năm gần đây khai thác rất tốt “mảnh đất” kinh dị trên bản đồ đa dạng các thể loại. Chất liệu dân gian truyền thống hay truyền thuyết đô thị hiện đại đều là những nguồn cung ý tưởng dồi dào cho nhà làm phim. Đỗ Quốc Trung cũng không là ngoại lệ khi chọn giai thoại Phí Phông để làm chủ đề chính trong phim mới lần này. Phí Phông: Quỷ Máu Rừng Thiêng đúng với tên gọi khi lấy bối cảnh vùng núi Tây Bắc tập trung phần lớn nội dung. Vẻ hùng vĩ tuyệt hảo của rừng già, sự mênh mông bạt ngàn nơi không gian ấy khiến người ta trở nên nhỏ bé. Sự đơn độc yếu thế trước thiên nhiên càng được tô điểm khi giữa khoảng không ấy chực chờ một điều đáng sơ đang rình rập họ như con mồi. Dù tầm nhìn trước mắt rất thoáng nhưng lại không hề có tí an toàn khi xung quanh chẳng có gì bảo vệ. Lúc này chỉ đợi đúng thời điểm, Phí Phông hoặc thế lực xấu xa nào đấy sẽ xuất hiện đoạt mạng nạn nhân xấu số nào đấy."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_phiphong_3.jpg',
                    'caption' => 'Hai anh em Còn và Dương dấn thân vào hành trình trừ tà nghẹt thở giữa núi rừng Tây Bắc'
                ],
                [
                    'type' => 'text',
                    'content' => "Ngôn ngữ hình ảnh của Phí Phông không dừng lại ở phần tĩnh của núi rừng, mà còn tạo nên ám ảnh ở phần động khi buổi trừ tà do Còn chủ trì là một trường đoạn đáng nhớ với các oán hồn, âm binh đầy ghê rợn hiện ra. Chúng không gào thét quá mức, không máu me bê bết. Chúng đáng sợ bởi chúng vốn ngự trị ở đấy suốt bao lâu, chúng chưa hề biến mất mà chỉ vất vưởng lặng lẽ, chẳng ai phát hiện được. Khâu hóa trang cũng là điểm cộng đáng chú ý khi những vết thương và lớp hóa trang khi bị quỷ nhập được chăm chút tỉ mỉ. Từng chi tiết nhỏ được tạo thủ công và thật sự gây khó chịu đến người xem nếu có ai mắc hội chứng sợ lỗ. Một cảm giác như thể đang nhập vai trực tiếp vào hành trình diệt trừ Phí Phông, khá thú vị và cũng ác mộng không kém. Về phần nhân vật, Kiều Minh Tuấn xứng đáng là linh hồn của Phí Phông: Quỷ Máu Rừng Thiêng. Một thầy pháp tận tâm với nghề cùng tôn chỉ ma quỷ hại người thì trách nhiệm của Còn là trừ ma cứu người. Ngay từ nhỏ, Còn đã muốn đi theo con đường của mẹ, lấy bà làm gương mà noi theo. Thậm chí, dù cho không may mắn sở hữu mắt âm dương như em gái mình nhưng Còn vẫn không e sợ trước những thế lực siêu nhiên có thể khiến anh mất mạng bất cứ lúc nào. Nếu Còn đại diện cho sự vững chắc về tâm lý và cả kỹ năng thì Dương như một trợ tá đắc lực luôn ủng hộ anh mình hết lòng. Cô bé không màng hiểm nguy và sẵn sàng cứu anh hai khi cái chết cận kề. Đoàn Minh Anh cho thấy sự tiến bộ qua từng vai diễn, hứa hẹn một “ngọc nữ” sáng giá của màn ảnh Việt trong tương lai. Nina Nutthacha Padovan – “sao nhí” người Thái lần đầu “lấn sân” phim Việt đã lập tức thể hiện tài năng diễn xuất khi hóa thân vào vai Lua đầy ma mị cuốn hút. Nina không ngại làm xấu hình tượng, chủ động lăn xả để có những khoảnh khắc “nặng đô” mang tính tâm linh. Ánh mắt biết nói giúp Nina xoay chuyển linh hoạt giữa các biểu cảm, khi thì đáng yêu ngây thơ, lúc thì u ám tà quái. Một bé gái 12 tuổi thì làm được gì chứ? Cẩn thận, vì Nina còn đem đến nhiều bất ngờ khác khiến người xem sởn da gà đấy! NSƯT Hạnh Thuý và Diệp Bảo Ngọc cũng để lại nhiều phân cảnh xuất thần, giúp khán giả có chuyến phiêu lưu trọn vẹn khi đến với Phí Phông: Quỷ Máu Rừng Thiêng."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_phiphong_4.jpg',
                    'caption' => 'Nghi lễ cúng tế trừ tà huyền bí và nỗi ám ảnh về bản chất tăm tối của lòng người'
                ],
                [
                    'type' => 'text',
                    'content' => "Đọng lại ở tác phẩm không đơn thuần là sự hung tàn của quỷ dữ, mà còn là lời nhắc nhở về bản thể xấu xa vốn tồn tại ẩn sâu dưới lớp vỏ bọc hào nhoáng mang danh: loài người!"
                ]
            ]
        ],
        [
            'title' => 'Hẹn Em Ngày Nhật Thực: "Tình Yêu" Đẹp Của Màn Ảnh Việt',
            'genre' => 'Tình Cảm',
            'thumb' => 'assets/review_henem_1.jpg',
            'excerpt' => 'Câu chuyện diễn ra tại một vùng quê yên bình có tên là Trà Mây, ở đây, tất cả mọi người đều theo đạo Công Giáo...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Câu chuyện diễn ra tại một vùng quê yên bình có tên là Trà Mây, ở đây, tất cả mọi người đều theo đạo Công Giáo. Một ngày, An Thiên (Khương Lê) – một anh chàng thợ điện tại thành phố – xuất hiện và đem lòng cảm mến với một cô gái xinh đẹp là Thiên Ân (Đoàn Thiên Ân). Dù mang một tình yêu thật đẹp, hai người cũng rất hợp nhau, nhưng có một điều vô tình ngăn cản tình yêu của họ – chính là tôn giáo. Sống trong một gia đình không hoàn thiện cùng với sự phản đối kịch liệt từ phía mẹ của Thiên Ân, liệu cô và Thiên có vượt qua được mọi thử thách và đến được với nhau? Mượn câu chuyện của tình yêu, đạo diễn đã phác họa lên được một hành trình tôn giáo vô cùng thuyết phục. Sở hữu một kịch bản chặt chẽ và đặt nặng tôn giáo nhưng các nhà làm phim của Hẹn Em Ngày Nhật Thực rất biết cách để khiến khán giả không thấy nhàm chán, một câu chuyện có sức hút đủ sức giữ người xem đến những giây phút cuối cùng."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_henem_2.jpg',
                    'caption' => 'Thiên Ân dịu dàng trong tà áo dài hồng cất cao tiếng hát thánh ca tại nhà thờ'
                ],
                [
                    'type' => 'text',
                    'content' => "Công Giáo hay Thiên Chúa Giáo đối với nhiều người thường khá cứng nhắc và đôi chỗ là cổ hủ, Hẹn Em Ngày Nhật Thực đề cao Công Giáo nhưng không hề lược bỏ điều đó. Thiên Chúa Giáo hiện lên vẫn rất thực tế như vậy, thế nhưng, sự cứng nhắc ấy đều có lí do và đều là điều mà đại đa số người Công Giáo hướng tới. Phim mới không làm người ngoại đạo trở nên ghét Công Giáo hơn, mà làm đủ tinh tế để họ hiểu được rằng tại sao Công Giáo lại có nhiều quy củ rắc rối và nhiều tâm lý khó hiểu như vậy. Bù lại, những điểm sáng của Thiên Chúa Giáo như những ngày Giáng Sinh hay những câu hát, câu tuyên thệ rất ý nghĩa vào những ngày trọng đại cũng được mang nguyên si vào phim, để mọi người thấy được sự thiêng liêng trong từng buổi lễ. Kịch bản phim thuyết phục, đi kèm câu chuyện tình yêu cũng rất thuyết phục. Tình yêu của cặp đôi Thiên Ân – An Thiên trong phim chiếu rạp không những không hề đao to búa lớn, mà nó lại bình dị đến mức siêu lòng. Thứ tình cảm được vun đắp từ những lần vô tình hay cố ý Thiên có mặt ở nhà Ân, hay những lúc họ đèo nhau trên chiếc xe đạp,.. vừa đẹp đẽ lại vừa nhẹ nhàng. Đôi khi ngôn ngữ tình yêu không cần phải thể hiện một cách quá phô trương, chỉ cần những điều nhỏ nhặt những đặt hết lòng vào đó đã là một tình yêu đúng nghĩa."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_henem_3.jpg',
                    'caption' => 'Đêm giao lưu văn nghệ thôn Trà Mây năm 1999 ghi dấu kỷ niệm tình yêu mộc mạc'
                ],
                [
                    'type' => 'text',
                    'content' => "Dùng chất liệu của những năm 90 hồi đó, thế nên những câu thoại và hành động của các nhân vật sẽ mang đôi chút sến súa (hay nói đúng là cringe), thế nhưng, điều đó đôi khi cũng là điểm mạnh vì những khán giả lớn đôi khi có thể mường tượng về bản thân thời đó mà mỉm cười. Dẫu vậy, Hẹn Em Ngày Nhật Thực vẫn có những nhân vật như cặp đôi Lực – Huệ của Huỳnh Phương và Nguyên Thảo sở hữu những câu joke có phần 'hiện đại' để cân bằng không khí, mang lại tiếng cười nhẹ nhàng cho tác phẩm. Như đã nói ở trên, Hẹn Em Ngày Nhật Thực được lấy cảm hứng từ những năm 90 thời đó, nên từ trang phục đến hình ảnh và âm thanh đều mang lại cảm giác rất cổ điển. Các nhà làm phim hay đã rất chỉn chu từ cách đi đứng, cách nói chuyện cũng như hành động của từng nhân vật. Không phải cố tạo ra không gian cũ kĩ nhưng là mang tới cảm giác chính khán giả đang sống trong khung cảnh đó, mọi thứ đều hiện lên vô cùng chân thực. Đâu đó là sự bình yêu của một vùng quê Công Giáo giản dị khiến người xem có cảm giác thật sự êm dịu."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_henem_4.jpg',
                    'caption' => 'Khoảnh khắc đám cưới ngập tràn hạnh phúc và sự chúc phúc của bà con xóm đạo'
                ],
                [
                    'type' => 'text',
                    'content' => "Được biết đến trước đó với tác phẩm Nụ Hôn Bạc Tỷ, và cũng giống như bộ phim của đạo diễn Thu Trang, Thiên Ân lần này cũng làm rất tốt trong hình ảnh một cô gái vướng vào mối tình tay ba. Nhưng khác với trước đây, lần này mối tình đó cô đã hoàn toàn hướng về một phía, và lúc này điểm sáng của Thiên Ân bắt đầu được nhấn mạnh. Lúc cần khóc thì cô khóc rất đau lòng, lúc cô cười hay hạnh phúc cô cũng thuyết phục được khán giả, một sự lột xác ngoạn mục. Thiên Ân hứa hẹn sẽ là nàng thơ được chào đón của màn ảnh Việt trong tương lai.\n\nNgược lại với nữ chính, Khương Lê lại có nhiều kinh nghiệm diễn xuất hơn. Xuất thân là một diễn viên của FapTV, trai đẹp may mắn được tham gia nhiều dự án lớn như Gái Già Lắm Chiêu V, hay gần đây là Báu Vật Trời Cho thế nên An Thiên chắc hẳn không làm khó được anh chàng. Hóa thân vào một nam chính có phần khắc khổ cùng tạo hình làm mất đi vẻ đẹp trai sẵn có, thế nhưng Khương Lê vẫn mang đến một màn trình diễn đáng nhớ. Chemistry của anh cùng với Thiên Ân thật sự đã tạo nên được một trong những mối tình đẹp nhất của màn ảnh Việt."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_henem_5.jpg',
                    'caption' => 'Tình mẫu tử sâu lắng và rào cản tôn giáo đầy trăn trở trong gia đình'
                ],
                [
                    'type' => 'text',
                    'content' => "Dù là một phim chiếu rạp mang nặng hình ảnh của Công Giáo, thế nhưng Hẹn Em Ngày Nhật Thực lại là một phim rất đáng trải nghiệm trong thời gian gần đây. Phim không chỉ mang đến một câu chuyện tình yêu đẹp mà còn nhiều thông điệp vô cùng nhân văn. Ý nghĩa của Thiên Chúa Giáo cũng được gửi gắm rất tinh tế như câu thoại của cha Lâm do Hứa Vĩ Văn thủ vai: \"Một người có thể chết đi, nhưng tình yêu của họ sẽ luôn tồn tại\"..."
                ]
            ]
        ],
        [
            'title' => 'Tiểu Yêu Quái Núi Lãng Lãng: Nếu Bạn Đang Cần Can Đảm, Hãy Xem Phim!',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/review_tieuyeu_1.jpg',
            'excerpt' => 'Trên núi Lãng Lãng có động Đại Vương. Ở nhà bếp, có một con Cóc ghẻ làm vị trí bét bảng, hèn kém nhất...',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'content' => "Trên núi Lãng Lãng có động Đại Vương. Ở nhà bếp, có một con Cóc ghẻ làm vị trí bét bảng, hèn kém nhất. Bạn thân Cóc ghẻ là Heo rừng, thi ba năm vẫn chưa đặt chân vào “biên chế” Đại vương động. Biết Heo khao khát cống-hiến, Cóc rủ Heo làm việc ít việc vặt, hi vọng tiến cử được bạn mình vào làm. Thế nhưng, chỉ vì phạm sai lầm nhỏ, hai đứa phải dắt nhau chạy trốn... Khi nghe nói về việc thầy trò Đường Tăng đi thỉnh kinh, Heo rừng liền nảy ra kế hoạch “ghê gớm”. Chúng sẽ cùng hai người nữa giả làm thầy trò Tôn Ngộ Không. Chúng đi Tây Thiên, thành Phật, trường sinh bất tử và mãi mãi không phải sợ những yêu quái lâu năm bắt nạt nữa. Câu chuyện bắt đầu! Tiểu Yêu Quái Núi Lãng Lãng do Xưởng phim hoạt hình Thượng Hải sản xuất. Đội ngũ 600 người đã làm việc cần cù suốt 4 năm để tạo ra 118 phút vô cùng sinh động trên màn ảnh rộng. Ra mắt tháng 8/2025, ban đầu bộ phim ra rạp như một cái tên vô danh. Thế nhưng, nội dung gần gũi, sống động và nhiều chi tiết ẩn ý giúp tác phẩm này trở thành “chú ngựa ô” tại phòng vé Trung Quốc. Phim đạt doanh thu hơn 215 triệu USD, trở thành phim hoạt hình 2D ăn khách nhất mọi thời đại tại Trung Quốc. Thậm chí, một số người xem còn đánh giá Tiểu Yêu Quái Núi Lãng Lãng hay vượt mặt bom tấn điện ảnh doanh thu cao nhất mọi thời đại tại Trung Quốc và phim hoạt hình doanh thu cao nhất mọi thời đại hiện nay – Na Tra 2. Nét vẽ Tiểu Yêu Quái Núi Lãng Lãng không quá xuất sắc nhưng lại giản dị, chân phương và chạm đến trái tim công chúng. Nhạc phim xúc động với những câu từ đắt giá: “Trước kia thói đời ức hiếp đành cam chịu, giờ đây Tây hành thỉnh kinh.” Tuy nhiên, khi mổ xẻ thành công Tiểu Yêu Quái Núi Lãng Lãng, chắc chắn không thể bỏ qua việc bộ phim lấy cảm hứng từ cốt truyện Tây Du Kí vô cùng nổi tiếng không chỉ ở Trung Quốc mà cả châu Á. Nguyên tác do nhà văn Ngô Thừa Ân chấp bút nổi tiếng đến mức người Trung Quốc khó ai không biết. Chính vì vậy, Tiểu Yêu Quái Núi Lãng Lãng chẳng cần dài dòng giới thiệu. Trừ bốn nhân vật chính, hầu hết nhân vật đều vừa lạ vừa quen. Phim vừa đem tới cho công chúng cảm giác đi từ bất ngờ này sang bất ngờ khác mà vẫn gần gũi và quen thuộc. Bốn thầy trò Đường Tăng xuất hiện thoáng qua với khung cảnh mờ ảo, không rõ mặt. Tuy nhiên, như trong rất nhiều tác phẩm lấy cảm hứng từ Tây Du Ký, Tề Thiên Đại Thánh Tôn Ngộ Không luôn giữ vai trò hết sức quan trọng. Câu chuyện đơn giản về đám tiểu yêu “yếu xìu” mơ mộng thỉnh kinh, trải qua những cuộc phiêu lưu có nụ cười có nước mắt chắc chắn sẽ khiến các bé thiếu nhi thích thú. Thế nhưng, đó chỉ là một phần ý nghĩa tác phẩm. Với đại đa số khán giả trưởng thành, Tiểu Yêu Quái Núi Lãng Lãng còn mang lại cảm giác khác."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tieuyeu_2.jpg',
                    'caption' => 'Bốn tiểu yêu quái dấn thân vào chuyến Tây hành đầy mơ mộng và trắc trở'
                ],
                [
                    'type' => 'text',
                    'content' => "Sao xem đám tiểu yêu này lại thi thoảng thấy quen thuộc quá? Đó chẳng phải câu chuyện của những kẻ tầng dưới xã hội phấn đấu làm việc vì một tương lai tươi sáng hay sao?"
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tieuyeu_3.jpg',
                    'caption' => 'Tâm tư của những sinh linh bé nhỏ vùng vẫy ở tầng đáy xã hội'
                ],
                [
                    'type' => 'text',
                    'content' => "Chú Heo rừng chia tay cha mẹ anh em, rời núi ba năm. Ngày ngày, chú cần mẫn chăm chỉ, cố nhặt nhạnh từng cơ hội vẫn không thể xin làm vị trí thấp nhất. Cóc ghẻ may mắn hơn, trở thành nhân viên chính thức nhưng mãi ở tầng áp chót. Dù Cóc cố gắng đến mấy cũng vô vọng, chỉ biết trông chờ vào ông cậu vừa xin được chân nhặt rau. Chồn vàng và Khỉ đột là kẻ tứ cố vô thân, nay đói mai no chẳng khác người làm công việc tự do."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tieuyeu_4.jpg',
                    'caption' => 'Những cuộc đàm đạo mộc mạc bên miếu thờ trước hiện thực cuộc đời nghiệt ngã'
                ],
                [
                    'type' => 'text',
                    'content' => "Khi hành trình bắt đầu, cả bốn tiểu yêu đều mơ hồ về con đường phía trước. Heo rừng và Cóc ghẻ đi chỉ vì trốn chạy. Chồn vàng và Khỉ đột bị lời đường mật về thỉnh kinh, về trường sinh bất tử “dụ dỗ”. Chỉ đến hồi trưởng thành hơn, chúng mới chính thức làm đúng mục đích của chuyến đi, chúng muốn tới Tây Thiên, chúng muốn từ “nobody” thành “somebody”, từ “vô danh” thành “có tên”. Thế nhưng, đâu dễ! Chúng vất vả vật lộn mưu sinh, phấn đấu hết mình vì kì vọng cao xa lại bị hiện thực cuộc đời quật ngã. “Tôn Ngộ Không quen biết Phật Tổ. Trư Bát Giới và Sa Tăng đều là thiên binh thiên tướng.”"
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_tieuyeu_5.jpg',
                    'caption' => 'Lá cờ của sự kiên cường và lòng can đảm bắt đầu lại từ đầu'
                ],
                [
                    'type' => 'text',
                    'content' => "Kết phim không bất ngờ, không “twist”, không gây sốc nhưng đủ để khán giả rơm rớm nước mắt và suy ngẫm. Đúng như cách đội ngũ sản xuất viết lời kết “Cho mỗi lần ta đủ can đảm để bắt đầu.” Tiểu Yêu Quái Núi Lãng Lãng là bộ phim nên xem và rất cần xem nếu hiện tại bạn đang chông chênh, bất an, lo sợ."
                ]
            ]
        ],
        [
            'title' => 'Huyết Thống: Bí Mật Gia Tộc Đầy Ám Ảnh Mùa Lễ Hội',
            'type' => 'preview',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/movie_huyetthong.jpg',
            'excerpt' => 'Có những lời nguyền không tự nhiên sinh ra, mà được truyền lại qua từng giọt máu chảy trong huyết quản. Ngay từ những khung hình đầu tiên, Huyết Thống đã kéo người xem vào một không gian tâm linh đặc quánh sự u ám và rùng rợn.',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_huyetthong_1.jpg',
                    'caption' => 'Nghi lễ tà thuật cổ xưa giữa khu rừng đêm mịt mùng khói sương trong Huyết Thống'
                ],
                [
                    'type' => 'text',
                    'content' => 'Có những lời nguyền không tự nhiên sinh ra, mà được truyền lại qua từng giọt máu chảy trong huyết quản. Ngay từ những khung hình đầu tiên, Huyết Thống đã kéo người xem vào một không gian tâm linh đặc quánh sự u ám và rùng rợn. Giữa khu rừng đêm mịt mùng khói sương, ánh lửa bập bùng từ những ngọn đuốc và vòng tròn nến soi rọi một nghi lễ tà thuật cổ xưa. Thầy pháp giang rộng hai tay hướng về phía bầu trời đêm như đang triệu hồi một thế lực hắc ám nào đó từ cõi âm, xung quanh là những người thân trong gia tộc đứng lặng lẽ chứng kiến trong sự căng thẳng tột độ. Không cần những màn hù dọa rẻ tiền, chính bầu không khí ngột ngạt, bí bách của những hủ tục và tà thuật truyền đời đã tạo nên một nỗi ám ảnh lạnh sống lưng: khi đức tin mù quáng và sự ích kỷ của thế hệ trước vô tình đặt lên vai con cháu một bản án định mệnh không lối thoát.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_huyetthong_2.jpg',
                    'caption' => 'Sự bất lực và giằng xé nội tâm của gia đình khi lời nguyền bắt đầu trỗi dậy'
                ],
                [
                    'type' => 'text',
                    'content' => 'Nhưng thứ đáng sợ nhất trong Huyết Thống không chỉ nằm ở những nghi lễ trong rừng sâu, mà là sự bất lực của con người khi bi kịch ập đến ngay trong chính gia đình mình. Khi lời nguyền bắt đầu trỗi dậy và đòi hỏi cái giá phải trả, nạn nhân đầu tiên lại chính là người vô tội nằm bất động trên giường bệnh với sợi chỉ đỏ buộc chặt nơi cổ tay như một sự trói buộc của số phận. Ánh sáng nhợt nhạt hắt qua khung cửa sổ bệnh viện càng làm nổi bật lên sự đối lập tàn nhẫn giữa y học hiện đại và những thế lực tâm linh vô hình. Nhìn ánh mắt u uất, dằn vặt của người đàn ông đứng lặng bên giường cùng sự lo âu, bất lực của người bà đứng phía cuối chân giường, người xem cảm nhận rõ rệt sự giằng xé nội tâm đến tột cùng. Họ vừa muốn cứu lấy người thân yêu nhất, vừa phải đối mặt với sự thật nghiệt ngã rằng: gốc rễ của căn bệnh quái ác này lại bắt nguồn từ chính tội lỗi và bí mật đen tối của dòng họ mình.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_huyetthong_3.jpg',
                    'caption' => 'Hình nhân thế mạng bốc cháy trong ngọn lửa xanh tím ma quái giữa vòng vây bùa chú'
                ],
                [
                    'type' => 'text',
                    'content' => 'Để phá giải lời nguyền hoặc che đậy một sự thật kinh hoàng, con người buộc phải dấn thân sâu hơn vào vòng xoáy của tà thuật. Hình ảnh chiếc hình nhân thế mạng bị đóng chiếc đinh sắt xuyên qua đỉnh đầu, bốc cháy trong ngọn lửa xanh tím ma quái giữa vòng vây của bùa chú và nến đỏ chính là đỉnh điểm của sự rùng rợn và tuyệt vọng. Ngọn lửa ấy không chỉ thiêu rụi một vật thế thân, mà còn như đang thiêu đốt linh hồn, lương tâm và cả sự bình yên cuối cùng của những kẻ đang cố gắng chống lại định mệnh. Huyết Thống khép lại bằng một dư vị lạnh lẽo và đầy ám ảnh: khi con người dùng tà thuật để giải quyết bi kịch của tà thuật, thì dù ngọn lửa có tắt, cái giá phải trả cho món nợ máu vẫn sẽ mãi đeo bám lấy từng thế hệ về sau.'
                ]
            ]
        ],
        [
            'title' => 'Người Mẹ Xấu: Góc Khuất Tâm Lý Và Tình Mẫu Tử Đầy Day Dứt',
            'type' => 'preview',
            'genre' => 'Tình Cảm',
            'thumb' => 'assets/movie_nguoimexau.jpg',
            'excerpt' => 'Ngay từ khi những hình ảnh đầu tiên trong buổi lễ khai máy được hé lộ, dự án điện ảnh Việt Nam mang tên Người Mẹ Xấu đã lập tức thu hút sự chú ý đặc biệt của khán giả yêu phim.',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_nguoimexau_1.jpg',
                    'caption' => 'Nghệ sĩ Hồng Đào và Steven Nguyễn rạng rỡ trong buổi lễ khai máy Người Mẹ Xấu'
                ],
                [
                    'type' => 'text',
                    'content' => 'Ngay từ khi những hình ảnh đầu tiên trong buổi lễ khai máy được hé lộ, dự án điện ảnh Việt Nam mang tên Người Mẹ Xấu đã lập tức thu hút sự chú ý đặc biệt của khán giả yêu phim. Không khí buổi khởi quay diễn ra vô cùng ấm áp và tràn đầy năng lượng tích cực với sự xuất hiện của nữ nghệ sĩ thực lực Hồng Đào sánh vai cùng nam diễn viên điển trai Steven Nguyễn. Khoảnh khắc cả hai cùng nhau nở nụ cười rạng rỡ, giơ tay tạo dáng trái tim đầy thân thiết bên cạnh máy quay trùm vải đỏ truyền thống và bàn cúng khai máy không chỉ cho thấy sự ăn ý tuyệt vời giữa hai thế hệ diễn viên, mà còn mở ra nhiều kỳ vọng về một câu chuyện tình mẫu tử đầy chiều sâu, gần gũi và giàu cảm xúc trên màn ảnh rộng.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_nguoimexau_2.jpg',
                    'caption' => 'Ánh mắt đầy trăn trở và tổn thương của nghệ sĩ Hồng Đào trong Người Mẹ Xấu'
                ],
                [
                    'type' => 'text',
                    'content' => 'Sức nặng tâm lý của Người Mẹ Xấu được lột tả trọn vẹn qua từng ánh mắt và khoảng lặng đắt giá của nghệ sĩ Hồng Đào. Trong khung hình cận cảnh qua vai đầy ngột ngạt giữa màn đêm tĩnh mịch, người mẹ hiện lên với trang phục đen giản dị, khẽ nghiêng đầu nhìn thẳng về phía người đối diện bằng ánh mắt vừa nghiêm nghị, vừa chất chứa bao nỗi niềm trăn trở và tổn thương khó gọi thành tên. Không cần một lời thoại lớn tiếng hay giọt nước mắt phô trương, chỉ riêng cái nhìn trĩu nặng ấy cũng đủ khiến người xem cảm nhận rõ rệt bức tường ngăn cách vô hình giữa hai thế hệ – nơi người mẹ mang tiếng "xấu" đang phải gồng mình gánh chịu những hiểu lầm của con cái để che giấu một sự thật còn tàn nhẫn hơn phía sau.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_nguoimexau_3.jpg',
                    'caption' => 'Steven Nguyễn rũ bỏ hình ảnh thư sinh với tạo hình gai góc, bụi bặm'
                ],
                [
                    'type' => 'text',
                    'content' => 'Không dừng lại ở một tác phẩm tâm lý gia đình thông thường, Người Mẹ Xấu còn gây bất ngờ lớn khi hé lộ màu sắc hành động – giang hồ đầy bụi bặm và gai góc. Rũ bỏ hình ảnh thư sinh quen thuộc, Steven Nguyễn xuất hiện với tạo hình phong trần trong chiếc áo ba lỗ đen, gương mặt lấm lem vết trầy xước và ánh mắt sắc lạnh khi cầm lái lao đi giữa con hẻm tối tăm ngập ánh đèn xanh ma mị. Kết hợp cùng hình tượng "bà mẹ hư hỏng" đầy nổi loạn của nghệ sĩ Hồng Đào và câu thoại như nhát dao cứa vào lòng tự tôn: "Không có ai nghĩ mày lương thiện đâu", bộ phim hứa hẹn mang đến những màn đánh võ đường phố chân thực, nghẹt thở cùng câu chuyện giằng xé số phận của những con người bị đẩy vào đường cùng.'
                ]
            ]
        ],
        [
            'title' => 'Phim Angry Birds 3: Biệt Đội Chim Điên Tái Xuất Rạp Chiếu',
            'type' => 'preview',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/movie_angrybirds3.jpg',
            'excerpt' => 'Sau nhiều năm vắng bóng trên màn ảnh rộng, hội chim "cọc tính" lừng danh của Đảo Chim chính thức trở lại trong phần phim thứ ba mang tên The Angry Birds Movie 3.',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_angrybirds3_1.jpg',
                    'caption' => 'Hội chim cọc tính trở lại với đồ họa 3D rực rỡ sắc màu nhiệt đới'
                ],
                [
                    'type' => 'text',
                    'content' => 'Sau nhiều năm vắng bóng trên màn ảnh rộng, hội chim "cọc tính" lừng danh của Đảo Chim chính thức trở lại trong phần phim thứ ba mang tên The Angry Birds Movie 3 (dự kiến khởi chiếu dịp cuối năm 2026). Ngay từ những khung hình đầu tiên, bộ phim đã chiêu đãi khán giả một bữa tiệc thị giác tràn ngập sắc màu nhiệt đới rực rỡ: từ những bãi biển cát trắng nắng vàng, những khu rừng dừa xanh mướt cho đến cuộc sống nhộn nhịp, đầy ắp tiếng cười của cư dân trên đảo. Với công nghệ hoạt hình 3D ngày càng sắc nét, từng sợi lông vũ xù lên mỗi khi Red nổi nóng hay từng biểu cảm "tấu hài" khó đỡ của Chuck và Bomb đều hiện lên sống động đến mức chỉ cần nhìn thôi cũng đủ bật cười. Không khí vui tươi, phóng khoáng đậm chất lễ hội đã biến tác phẩm trở thành lựa chọn giải trí hoàn hảo cho mọi lứa tuổi.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_angrybirds3_2.jpg',
                    'caption' => 'Pha "đứng tim" hài hước của Red khi làm bảo mẫu che chở chú chim non'
                ],
                [
                    'type' => 'text',
                    'content' => 'Sức hút khó cưỡng của The Angry Birds Movie 3 đến từ những tình huống "dở khóc dở cười" được dàn dựng duyên dáng đến từng chi tiết nhỏ. Ngay trong không gian căn bếp gỗ tưởng chừng bình yên và ấm cúng, Red lại rơi vào một pha "đứng tim" đúng nghĩa khi phải ôm chặt chú chim non lông xù đeo cặp kính vàng to tròn né tránh hàng loạt con dao làm bếp và dụng cụ mở nút chai bất ngờ cắm phập xuống sàn nhà ngay trước mũi. Góc máy đặt sát mặt sàn kết hợp cùng biểu cảm vừa hốt hoảng, vừa ra dáng "bảo mẫu" che chở của chú chim đỏ nóng tính tạo nên một sự tương phản vô cùng đáng yêu và hài hước. Từng sợi lông vũ tơi xốp của chú chim non hay nét mặt trợn tròn mắt của Red đều được trau chuốt sống động, hứa hẹn mang đến những tràng cười sảng khoái không dứt cho khán giả ở mọi lứa tuổi.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_angrybirds3_3.jpg',
                    'caption' => 'Bộ đôi "cây hài" quốc dân Bomb và Chuck tung hứng ăn ý'
                ],
                [
                    'type' => 'text',
                    'content' => 'Nhắc đến The Angry Birds Movie 3, sẽ là một thiếu sót lớn nếu bỏ qua bộ đôi "cây hài" quốc dân Bomb và Chuck – hai nhân tố luôn biết cách biến mọi tình huống bình thường nhất trở thành một sân khấu tấu hài khó đỡ. Ngay trong không gian căn nhà gỗ ngập nắng ấm áp, hình ảnh chàng chim đen to xác Bomb đứng giang rộng hai cánh đầy kịch tính trong khi ngòi nổ trên đỉnh đầu đã bắt đầu tóe lửa xì khói, còn phía dưới chân lại là gương mặt ngây ngô, hớn hở của Chuck ló lên đã tạo nên một khung hình vừa đáng yêu, vừa buồn cười đến chảy nước mắt. Sự tung hứng ăn ý giữa một kẻ lúc nào cũng "sẵn sàng phát nổ" và một kẻ chuyên gia "châm ngòi" rắc rối chính là gia vị hoàn hảo giúp bộ phim giữ trọn nguồn năng lượng tích cực, rộn rã tiếng cười từ đầu đến cuối.'
                ]
            ]
        ],
        [
            'title' => 'Thám Tử Kiên: Lời Nguyền Hoàng Kim – Vụ Án Bí Ẩn Giữa Trùng Khơi',
            'type' => 'preview',
            'genre' => 'Tâm Lý',
            'thumb' => 'assets/movie_thamtukien2.jpg',
            'excerpt' => 'Chỉ qua vài khung hình ngắn ngủi trong Thám tử Kiên: Lời nguyền hoàng kim, đạo diễn Victor Vũ đã lập tức kéo người xem vào một bầu không khí trinh thám – kỳ bí nặng trĩu sát khí, u tối và gai góc hơn hẳn phần trước.',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_thamtukien2_1.jpg',
                    'caption' => 'Con thuyền buồm mắc cạn bên ghềnh đá và bóng dáng đơn độc của Thám tử Kiên'
                ],
                [
                    'type' => 'text',
                    'content' => "Chỉ qua vài khung hình ngắn ngủi trong Thám tử Kiên: Lời nguyền hoàng kim, đạo diễn Victor Vũ đã lập tức kéo người xem vào một bầu không khí trinh thám – kỳ bí nặng trĩu sát khí, u tối và gai góc hơn hẳn phần trước.\n\nMở đầu là một đại cảnh choáng ngợp nhưng rợn người: con thuyền buồm mắc cạn trơ trọi bên ghềnh đá hiểm trở của Bãi Đá Nhảy. Trên boong tàu không một bóng người sống sót, chỉ còn lại la liệt thi thể thủy thủ nằm bất động giữa đống dây thừng và những thùng hàng. Dáng đứng đơn độc của Thám tử Kiên từ phía sau không chỉ gợi cảm giác cô độc trước một vụ thảm sát vượt ngoài sức tưởng tượng, mà còn báo hiệu hành trình phá án lần này đã vươn ra khỏi phạm vi làng quê yên ả, chạm tới những bí mật đẫm máu từ khơi xa."
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_thamtukien2_2.jpg',
                    'caption' => 'Hiện trường án mạng tàn khốc đầy ám ảnh trong không gian kín'
                ],
                [
                    'type' => 'text',
                    'content' => 'Chưa dừng lại ở đó, ống kính lập tức đẩy sự căng thẳng lên cực điểm với một hiện trường án mạng tàn khốc trong không gian kín. Thi thể nạn nhân được đắp chiếu vội vàng trên nền sàn gỗ tối màu, để lộ đôi bàn chân bê bết máu cùng những vệt máu bắn dài trên vách tường trắng — dấu tích của một cuộc giằng co hoặc một màn hạ sát lạnh lùng không chút nương tay. Con dao nằm trơ trọi bên cạnh như một lời thách thức ngạo mạn của hung thủ gửi thẳng tới người điều tra.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_thamtukien2_3.jpg',
                    'caption' => 'Ngôi nhà tranh bốc cháy ngùn ngụt giữa màn đêm đặc quánh'
                ],
                [
                    'type' => 'text',
                    'content' => 'Và rồi, tất cả dường như bị nhấn chìm trong biển lửa ở phân cảnh cuối. Giữa màn đêm đặc quánh, ngôi nhà tranh vách đất bốc cháy ngùn ngụt, ánh lửa đỏ rực xé toạc bóng tối. Hình bóng người lữ khách khoác tay nải, tay chống gậy đứng lặng nhìn tro tàn mang theo quá nhiều câu hỏi bỏ ngỏ: đó là màn đốt nhà phi tang chứng cứ của kẻ thủ ác, hay là sự khởi đầu cho một cuộc dấn thân không đường lui để giải mã lời nguyền hoàng kim?'
                ]
            ]
        ],
        [
            'title' => 'Nhất Quỷ Nhì Ma: Nỗi Kinh Hoàng Đằng Sau Giờ Tan Trường',
            'type' => 'preview',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/movie_nhatquynhima.jpg',
            'excerpt' => 'Không khí rùng rợn được đẩy lên đến tột độ qua khung hình đầy ám ảnh bên trong căn phòng tối tăm, ẩm thấp với bùa chú vàng đỏ và những bí mật tâm linh học đường.',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_nhatquynhima_1.jpg',
                    'caption' => 'Không gian tâm linh ngột ngạt với bùa chú và bàn thờ nghi ngút khói hương'
                ],
                [
                    'type' => 'text',
                    'content' => 'Không khí rùng rợn được đẩy lên đến tột độ qua khung hình đầy ám ảnh bên trong căn phòng tối tăm, ẩm thấp: trước bức tường gỗ cũ kỹ dán chi chít những lá bùa chú vàng đỏ, giấy tiền vàng mã và khung di ảnh mờ ảo trên bàn thờ nghi ngút khói hương, bóng lưng bất động của người phụ nữ tóc dài hiện lên như đang bị một thế lực vô hình thôi miên. Ánh đèn đỏ rực như máu hắt lên từng lá bùa đối lập hoàn toàn với mảng tối xanh lạnh lẽo nơi khung cửa bên cạnh, tạo nên một cảm giác ngột ngạt, bí bách đến nghẹt thở. Không cần bất kỳ bóng ma nào lao ra hù dọa, chính sự tĩnh lặng chết chóc của không gian tâm linh đậm màu bùa ngải ấy đã đủ sức bóp nghẹt tâm trí người xem, báo hiệu một nghi thức cấm kỵ hay một lời nguyền oan nghiệt đang từng bước nuốt chửng lấy linh hồn nhân vật.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_nhatquynhima_2.jpg',
                    'caption' => 'Đời sống học đường hiện đại với những màn "hóng biến" đặc trưng tuổi học trò'
                ],
                [
                    'type' => 'text',
                    'content' => 'Không chỉ gói gọn trong bầu không khí ma mị, u tối của những nghi thức tâm linh, Nhất Quỷ Nhì Ma còn tái hiện một cách cực kỳ chân thực và sống động đời sống học đường hiện đại với những màn "hóng biến" ồn ào đặc trưng của tuổi học trò. Dưới ánh sáng ban ngày tươi sáng nơi hành lang lớp học, hình ảnh nhóm nam sinh nữ sinh trong bộ đồng phục sơ mi trắng, nơ caro xanh đồng loạt há hốc mồm kinh ngạc, kẻ ôm mặt sửng sốt, người vội vàng giơ điện thoại lên quay chụp đã tạo nên một lát cắt vừa hài hước, vừa rất đời. Chính sự đan xen đầy tương phản giữa những phút giây "tám chuyện", tò mò hiếu kỳ của lứa tuổi nhất quỷ nhì ma với những bí mật rùng rợn ẩn giấu sau giờ tan trường đã khiến câu chuyện trở nên gần gũi, lôi cuốn và giữ chân khán giả từ đầu đến cuối.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_nhatquynhima_3.jpg',
                    'caption' => 'Góc khuất rùng rợn trong ngôi trường khi màn đêm buông xuống'
                ],
                [
                    'type' => 'text',
                    'content' => 'Quên đi những khung hình học đường ngập tràn nắng vàng hay tiếng cười vô tư thường thấy, Nhất Quỷ Nhì Ma kéo người xem bước thẳng vào một không gian u tối, ngột ngạt và rùng rợn đến lạnh sống lưng. Ngay từ những thước phim đầu tiên, bầu không khí tâm linh ma mị đã bao trùm lấy từng góc khuất của ngôi trường khi màn đêm buông xuống. Giữa căn phòng bê tông lạnh lẽo, ẩm thấp, hình ảnh một bóng người mặc áo hoodie ngồi bất động quay lưng, bàn tay giơ lên như đang thực hiện một nghi thức kỳ bí hay rơi vào trạng thái bị thao túng giữa làn khói mờ ảo đã tạo nên một nỗi ám ảnh thị giác cực mạnh. Sự tương phản gắt gao giữa mảng tối xanh thẫm cô độc và luồng ánh sáng đỏ rực như máu hắt ra từ phía sau không chỉ báo hiệu điềm gở, mà còn ngầm khẳng định: có những ranh giới tâm linh một khi đã vô tình chạm tới thì sẽ không bao giờ có đường lui.'
                ]
            ]
        ],
        [
            'title' => 'Chuyến Đi Nhớ Đời: Cuộc Chiến Sinh Tồn Giữa Đại Dương Cuồng Nộ',
            'type' => 'preview',
            'genre' => 'Gia Đình',
            'thumb' => 'assets/movie_chuyendinhodoi.jpg',
            'excerpt' => 'Không cần những màn hù dọa ồn ào, Chuyến Đi Nhớ Đời ngay lập tức bóp nghẹt cảm xúc người xem bằng một khung hình toàn cảnh đầy ám ảnh giữa đại dương sâu thẳm và bầu trời mây giông nặng trĩu.',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_chuyendinhodoi_1.png',
                    'caption' => 'Con tàu nhỏ bé đơn độc rẽ sóng giữa đại dương đen ngòm và bầu trời giông bão'
                ],
                [
                    'type' => 'text',
                    'content' => 'Không cần những màn hù dọa ồn ào, Chuyến Đi Nhớ Đời ngay lập tức bóp nghẹt cảm xúc người xem bằng một khung hình toàn cảnh đầy ám ảnh: giữa đại dương sâu thẳm đen ngòm và bầu trời mây giông nặng trĩu như sắp sập xuống, một con tàu nhỏ bé vẫn đơn độc rẽ sóng lao thẳng về phía trước. Sự đối lập choáng ngợp giữa thiên nhiên cuồng nộ, mênh mông không bến bờ với thân phận nhỏ nhoi của con người đã tạo nên một điềm báo lạnh người ngay từ phút mở đầu. Từng vệt sóng trắng xóa xé toạc mặt biển tối sẫm không chỉ mở ra một chuyến hải trình đầy bất trắc, mà còn kéo người xem bước vào một không gian ngột ngạt, cô lập hoàn toàn với thế giới bên ngoài – nơi mọi sai lầm đều phải trả giá bằng chính mạng sống của mình.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_chuyendinhodoi_2.jpg',
                    'caption' => 'Sự hoảng loạn và căng thẳng tột độ trên khoang thuyền khi gặp bão dữ'
                ],
                [
                    'type' => 'text',
                    'content' => 'Thế nhưng, trên mặt nước mênh mông, ranh giới giữa sự bình yên và hiểm nguy chỉ cách nhau một cơn giông bất chợt. Khi con thuyền gặp sự cố chết máy, lạc hướng giữa vùng nước sâu mênh mông không một bóng người, thời tiết đột ngột chuyển xấu với những cơn sóng dữ cuộn trào và mưa giông xối xả, chuyến đi lập tức biến thành cuộc chiến sinh tồn nghẹt thở. Không còn tiếng cười đùa, thay vào đó là sự hoảng loạn, lạnh cóng và nỗi sợ hãi tột độ khi con thuyền nhỏ bé chao đảo chực chờ lật úp. Giữa ranh giới mong manh của sự sống và cái chết, áp lực khủng khiếp đã lột trần bản chất thật của từng con người: những mâu thuẫn ngầm, sự ích kỷ bản năng và cả những bí mật giấu kín bấy lâu nay bắt đầu bùng nổ ngay trên khoang thuyền chật hẹp.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_chuyendinhodoi_3.jpg',
                    'caption' => 'Khoảnh khắc bình yên khi bình minh ló dạng sau đêm bão tố dữ dội'
                ],
                [
                    'type' => 'text',
                    'content' => 'Điểm đắt giá nhất của Chuyến Đi Nhớ Đời nằm ở cách bộ phim bóc tách sự chuyển biến tâm lý con người khi bị dồn vào đường cùng giữa biển nước bao la. Đứng trước lựa chọn sinh tử, mỗi nhân vật buộc phải gạt bỏ cái tôi cá nhân để nắm lấy tay nhau cùng vượt qua cơn hoạn nạn. Hình ảnh con thuyền trầy xước, lặng lẽ trôi dạt trong ánh bình minh đầu tiên ló dạng sau đêm bão tố, cùng những con người kiệt sức nhưng vẫn bình an bên nhau mang lại cảm giác vỡ òa đầy xúc động. Khép lại bộ phim, Chuyến Đi Nhớ Đời để lại dư âm sâu lắng về giá trị của tình bạn, lòng bao dung và bài học trưởng thành đắt giá: sau mọi giông bão cuộc đời, thứ giữ ta không gục ngã chính là sự tử tế và những người sẵn sàng ở lại bên ta đến phút cuối cùng.'
                ]
            ]
        ],
        [
            'title' => 'Kỷ Băng Hà: Điểm Bùng Nổ – Sự Trở Lại Của Bộ Ba Thời Tiền Sử',
            'type' => 'preview',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/movie_kybangha.jpg',
            'excerpt' => 'Sau hơn một thập kỷ vắng bóng trên màn ảnh rộng, thương hiệu hoạt hình huyền thoại gắn liền với tuổi thơ của hàng triệu khán giả chính thức tái xuất với phần phim thứ 6 mang tên Kỷ Băng Hà: Điểm Bùng Nổ (Ice Age: Boiling Point, dự kiến khởi chiếu đầu năm 2027).',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_kybangha_1.jpg',
                    'caption' => 'Bộ ba Manny, Diego, Sid cùng cả bầy đàn tái xuất trong Kỷ Băng Hà: Điểm Bùng Nổ'
                ],
                [
                    'type' => 'text',
                    'content' => 'Sau hơn một thập kỷ vắng bóng trên màn ảnh rộng, thương hiệu hoạt hình huyền thoại gắn liền với tuổi thơ của hàng triệu khán giả chính thức tái xuất với phần phim thứ 6 mang tên Kỷ Băng Hà: Điểm Bùng Nổ (Ice Age: Boiling Point, dự kiến khởi chiếu đầu năm 2027). Đúng như tên gọi đầy sức nóng của mình, bộ phim đánh dấu một bước ngoặt ngoạn mục về mặt bối cảnh: tạm rời xa những cánh đồng băng tuyết trắng xóa quen thuộc, bầy đàn của voi ma mút Manny buộc phải dấn thân vào những góc khuất chưa từng được khám phá của Thế Giới Đã Mất. Tại đây, băng giá nhường chỗ cho những dãy núi lửa sục sôi, những dòng sông dung nham đỏ rực và những cột hơi nước khổng lồ phun trào từ lòng đất. Sự đối lập thị giác đầy choáng ngợp giữa những sinh vật của kỷ băng hà và một thế giới rực lửa đã ngay lập tức thổi một luồng sinh khí mới mẻ, kịch tính vào loạt phim vốn đã rất quen thuộc.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_kybangha_2.jpg',
                    'caption' => 'Chú sóc Scrat và nỗi ám ảnh hạt dẻ bất diệt trở lại đầy duyên dáng'
                ],
                [
                    'type' => 'text',
                    'content' => 'Dù bối cảnh có thay đổi khắc nghiệt đến đâu, linh hồn của Kỷ Băng Hà vẫn nằm trọn ở sự tung hứng duyên dáng và tình cảm gia đình ấm áp của bộ ba kinh điển: Manny cộc cằn nhưng giàu trách nhiệm, hổ răng kiếm Diego điềm tĩnh và chàng lười Sid lắm lời, hậu đậu. Chuyến phiêu lưu tiến sâu vào vùng lõi núi lửa liên tục đẩy cả nhóm vào những tình huống "dở khóc dở cười", từ những màn chạy trốn thót tim khỏi dòng nham thạch đang dâng cao cho đến cuộc chạm trán bất đắc dĩ với những loài khủng long và sinh vật tiền sử kỳ dị. Tất nhiên, không thể thiếu sự góp mặt của chú sóc Scrat cùng nỗi ám ảnh hạt dẻ bất diệt – nhân vật luôn vô tình châm ngòi cho mọi thảm họa địa chất kinh thiên động địa, mang lại những tràng cười sảng khoái xuyên suốt hành trình.'
                ],
                [
                    'type' => 'text',
                    'content' => 'Hơn cả một chuyến phiêu lưu giải trí mãn nhãn với kỹ xảo hiện đại, Kỷ Băng Hà: Điểm Bùng Nổ còn là câu chuyện cảm động về sự thích nghi và sức mạnh của tình thân khi đối mặt với sự thay đổi của thời cuộc. Khi thế giới xung quanh liên tục rung chuyển và mọi vùng an toàn đều bị phá vỡ, thứ duy nhất giữ cho cả bầy đàn đứng vững chính là sự gắn kết không bao giờ tách rời. Với sự trở lại của dàn diễn viên lồng tiếng nguyên bản từng làm nên tên tuổi cho loạt phim, Kỷ Băng Hà: Điểm Bùng Nổ hứa hẹn sẽ là món quà điện ảnh rực rỡ, tràn ngập tiếng cười và cảm xúc dành cho mọi thế hệ khán giả vào dịp đầu năm 2027.'
                ]
            ]
        ],
        [
            'title' => 'Viên Đạn Cuối Cùng: Áp Lực Đỉnh Cao Và Khoảnh Khắc Định Mệnh',
            'type' => 'preview',
            'genre' => 'Tâm Lý',
            'thumb' => 'assets/movie_viendancuoicung.jpg',
            'excerpt' => 'Khán giả như được dẫn dắt qua trọn vẹn cung bậc cảm xúc của hành trình chinh phục đỉnh cao vinh quang trong bộ môn bắn súng đầy khắc nghiệt.',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_viendancuoicung_1.jpg',
                    'caption' => 'Khoảnh khắc tập trung cao độ trên trường bắn trong Viên Đạn Cuối Cùng'
                ],
                [
                    'type' => 'text',
                    'content' => 'Khán giả như được dẫn dắt qua trọn vẹn cung bậc cảm xúc của hành trình chinh phục đỉnh cao vinh quang trong bộ môn bắn súng đầy khắc nghiệt. Ở phía sau ánh hào quang của trường bắn là căn phòng tập trầm mặc, nơi người huấn luyện viên tận tụy đứng trước tấm bảng xanh chi chít những dòng phấn ghi lại từng cột mốc điểm số, từng phương án chiến thuật và cả khát vọng cháy bỏng hướng về tấm huy chương vàng Olympic gắn liền với hình ảnh lá cờ đỏ sao vàng thiêng liêng. Mỗi nét vẽ trên bảng không chỉ là bài toán kỹ thuật khô khan, mà còn là tâm huyết, là sự đồng hành lặng thầm của người thầy luôn dõi theo từng nhịp thở và sự ổn định tâm lý của học trò trước ngưỡng cửa lịch sử.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_viendancuoicung_2.jpg',
                    'caption' => 'Người huấn luyện viên tận tụy bên tấm bảng chiến thuật hướng tới huy chương vàng Olympic'
                ],
                [
                    'type' => 'text',
                    'content' => 'Khán giả như được dẫn dắt qua trọn vẹn cung bậc cảm xúc của hành trình chinh phục đỉnh cao vinh quang trong bộ môn bắn súng đầy khắc nghiệt. Ở phía sau ánh hào quang của trường bắn là căn phòng tập trầm mặc, nơi người huấn luyện viên tận tụy đứng trước tấm bảng xanh chi chít những dòng phấn ghi lại từng cột mốc điểm số, từng phương án chiến thuật và cả khát vọng cháy bỏng hướng về tấm huy chương vàng Olympic gắn liền với hình ảnh lá cờ đỏ sao vàng thiêng liêng. Mỗi nét vẽ trên bảng không chỉ là bài toán kỹ thuật khô khan, mà còn là tâm huyết, là sự đồng hành lặng thầm của người thầy luôn dõi theo từng nhịp thở và sự ổn định tâm lý của học trò trước ngưỡng cửa lịch sử.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_viendancuoicung_3.jpg',
                    'caption' => 'Hình ảnh đối thủ trên bục vinh quang thắp lên ngọn lửa quyết tâm chinh phục đỉnh cao'
                ],
                [
                    'type' => 'text',
                    'content' => "Để có được bản lĩnh ấy, động lực không chỉ đến từ những buổi tập luyện cô độc mà còn được thắp lửa từ chính hình ảnh đối thủ rạng rỡ bước lên bục nhận tấm huy chương danh giá cùng bó hoa chiến thắng. Khoảnh khắc chứng kiến đối thủ chạm tay vào đỉnh cao ấy không làm nhân vật chính chùn bước, trái lại trở thành ngọn lửa thôi thúc anh nhìn lại chính mình, biến sự ngưỡng mộ và khát khao chinh phục thành quyết tâm tập luyện gấp bội để vượt qua cái bóng của những người đi trước.\n\nViên Đạn Cuối Cùng không đơn thuần là một bộ phim về thể thao hay những màn so tài kịch tính, mà còn là bản anh hùng ca giàu cảm xúc về tình thầy trò gắn bó, về lòng tự tôn dân tộc và niềm tin mãnh liệt rằng chỉ cần giữ vững mục tiêu, mọi giấc mơ lớn đều có thể chạm tới."
                ]
            ]
        ],
        [
            'title' => 'Werwulf Ma Sói: Lời Nguyền Trăng Tròn Nơi Rừng Sâu',
            'type' => 'preview',
            'genre' => 'Kinh Dị',
            'thumb' => 'assets/movie_werwulf.jpg',
            'excerpt' => 'Sau thành công vang dội của Nosferatu, bậc thầy dòng phim kinh dị nghệ thuật Robert Eggers tiếp tục đưa khán giả bước vào một thế giới hắc ám, nguyên thủy và tàn nhẫn hơn bao giờ hết mang tên Werwulf.',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_werwulf_1.jpg',
                    'caption' => 'Khung hình u ám, lạnh lẽo vùng nông thôn nước Anh thế kỷ 14 trong Werwulf'
                ],
                [
                    'type' => 'text',
                    'content' => 'Sau thành công vang dội của Nosferatu, bậc thầy dòng phim kinh dị nghệ thuật Robert Eggers tiếp tục đưa khán giả bước vào một thế giới hắc ám, nguyên thủy và tàn nhẫn hơn bao giờ hết mang tên Werwulf. Bỏ qua những truyền thuyết ma sói hiện đại bóng bẩy, bộ phim kéo người xem ngược dòng thời gian về vùng nông thôn nước Anh thế kỷ 14 – một thế giới chỉ toàn bùn đất, mưa lạnh, sương mù dày đặc và sự mê tín đến cực đoan. Từng khung hình vuông vức quay bằng phim nhựa 35mm phủ lên vạn vật một lớp màu nhợt nhạt, lạnh lẽo và bệnh hoạn, khiến người xem có cảm giác như đang chứng kiến một bức tranh khắc gỗ thời Trung cổ bước ra đời thực. Ở nơi đó, con người sống thu mình bên những đống lửa tàn, nơm nớp lo sợ trước tiếng hú vang vọng từ những cánh rừng già đầy ma quỷ.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_werwulf_2.jpg',
                    'caption' => 'Bi kịch gia đình và sự giằng xé nhân tính giữa lời nguyền khế ước quỷ dữ'
                ],
                [
                    'type' => 'text',
                    'content' => 'Điểm khiến Werwulf trở nên ám ảnh và khác biệt hoàn toàn nằm ở bản chất của lời nguyền. Trong thế giới của Robert Eggers, không ai vô tình trở thành ma sói chỉ vì một vết cắn dưới ánh trăng tròn; hóa thú ở đây là kết quả của một khế ước kinh hoàng – khi con người tự nguyện đánh đổi linh hồn cho Quỷ dữ. Nhân vật chính (do Aaron Taylor-Johnson thủ vai) hiện lên như một cái xác rỗng không linh hồn, sống trong sự giằng xé thể xác lẫn tinh thần tột cùng khi bản năng quái thú từng ngày nuốt chửng nhân tính. Giữa vũng lầy của tội lỗi và sự đọa đày, sợi dây duy nhất níu giữ anh lại với phần "người" chính là tình yêu dành cho người vợ tảo tần (Lily-Rose Depp) và những đứa con thơ – những người đang đứng trước nguy cơ bị chính con quái vật bên trong anh hủy diệt.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_werwulf_3.jpg',
                    'caption' => 'Cuộc đi săn đẫm máu giữa rừng sâu đầy tuyệt vọng trong Werwulf'
                ],
                [
                    'type' => 'text',
                    'content' => 'Khi nỗi kinh hoàng bao trùm cả thị trấn, cuộc đi săn đẫm máu chính thức bắt đầu với sự xuất hiện của gã thợ săn tàn nhẫn (Willem Dafoe). Không có những màn biến hình kỹ xảo hào nhoáng hay những pha hành động siêu anh hùng, Werwulf lột tả sự tàn bạo một cách trần trụi, ghê rợn và đầy tuyệt vọng. Cuộc đối đầu giữa thợ săn, quái thú và bóng ma của Quỷ dữ không chỉ là cuộc chiến sinh tồn giữa bùn máu, mà còn là bi kịch về sự cứu rỗi và cái giá của tội lỗi. Đúng như lời đạo diễn từng khẳng định đây là kịch bản đen tối nhất ông từng viết, Werwulf hứa hẹn sẽ là một trải nghiệm điện ảnh nặng đô, ám ảnh và lạnh sống lưng bậc nhất dịp cuối năm.'
                ]
            ]
        ],
        [
            'title' => 'Gatto: Cuộc Phiêu Lưu Của Mèo Nero Giữa Thành Phố Venice',
            'type' => 'preview',
            'genre' => 'Hoạt Hình',
            'thumb' => 'assets/movie_gatto.jpg',
            'excerpt' => 'Sau thành công đầy chất thơ của Luca, đạo diễn Enrico Casarosa một lần nữa đưa khán giả trở lại nước Ý mộng mơ qua siêu phẩm hoạt hình Gatto (dự kiến ra mắt tháng 3/2027).',
            'content_blocks' => [
                [
                    'type' => 'image',
                    'src' => 'assets/review_gatto_1.jpg',
                    'caption' => 'Thành phố sông nước Venice cổ kính như một bức tranh sơn dầu biết chuyển động trong Gatto'
                ],
                [
                    'type' => 'text',
                    'content' => 'Sau thành công đầy chất thơ của Luca, đạo diễn Enrico Casarosa một lần nữa đưa khán giả trở lại nước Ý mộng mơ qua siêu phẩm hoạt hình Gatto (dự kiến ra mắt tháng 3/2027). Rời xa vùng biển Portorosso ngập nắng, lần này ống kính của Pixar hướng về thành phố sông nước Venice cổ kính – nơi những con kênh đào uốn lượn, những cây cầu đá rêu phong và các ngõ nhỏ chằng chịt hiện lên hệt như một bức tranh sơn dầu biết chuyển động. Giữa không gian đậm chất nghệ thuật ấy, nhân vật chính Nero – một chú mèo đen mang tiếng xấu vì những định kiến mê tín dị đoan của người dân địa phương – hiện lên vừa cô độc, vừa tinh nghịch. Bằng việc lần đầu tiên kết hợp kỹ xảo 3D hiện đại với nét cọ vẽ tay 2D truyền thống, Gatto hứa hẹn mang đến một trải nghiệm thị giác ấm áp, hoài niệm và đầy mê hoặc ngay từ những giây phút đầu tiên.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_gatto_2.jpg',
                    'caption' => 'Thế giới ngầm của loài mèo với gã trùm Rocco đầy quyền lực tại Venice'
                ],
                [
                    'type' => 'text',
                    'content' => 'Tuy nhiên, cuộc sống của Nero tại Venice hoàn toàn không phải là chuỗi ngày dạo chơi thư thái. Đằng sau vẻ ngoài lãng mạn của thành phố du lịch là một "thế giới ngầm" của loài mèo được vận hành bởi những quy tắc khắc nghiệt. Sau nhiều năm lang bạt và vô tình đánh mất tới 8 trên 9 mạng sống của mình, Nero rơi vào cảnh nợ nần chồng chất với Rocco – gã trùm mèo xã hội đen đầy quyền lực và nguy hiểm của vùng. Không chỉ phải tìm cách xoay xở để giữ lấy mạng sống duy nhất còn lại, chú mèo sợ nước này còn bất đắc dĩ bị cuốn vào cuộc sống của Maja, một nữ nghệ sĩ đường phố nhận nuôi cậu ngoài ý muốn. Sự đối lập giữa những màn rượt đuổi kịch tính dưới bóng tối của băng đảng và những khoảnh khắc êm đềm bên tiếng nhạc đường phố đã tạo nên nhịp điệu vừa hài hước, vừa căng thẳng cho bộ phim.'
                ],
                [
                    'type' => 'image',
                    'src' => 'assets/review_gatto_3.jpg',
                    'caption' => 'Tình bạn bất ngờ giữa Nero và nữ nghệ sĩ đường phố Maja bên tiếng đàn violin'
                ],
                [
                    'type' => 'text',
                    'content' => 'Ẩn sau câu chuyện phiêu lưu kỳ thú của loài mèo, Gatto thực chất là một hành trình chiêm nghiệm sâu sắc về ý nghĩa của sự tồn tại – đặc trưng làm nên thương hiệu của Pixar. Khi chỉ còn duy nhất một cơ hội sống cuối cùng, Nero buộc phải đối diện với câu hỏi lớn nhất đời mình: Liệu 8 kiếp trước có đang trôi qua vô nghĩa, và thế nào mới là sống một cuộc đời trọn vẹn? Tình bạn bất ngờ với cô nghệ sĩ đường phố Maja cùng những người bạn kỳ quặc nơi góc phố Venice dần giúp Nero nhận ra giá trị thực sự của sự gắn kết, âm nhạc và lòng dũng cảm. Gatto không chỉ là một bộ phim hoạt hình giải trí đơn thuần, mà là một lời nhắc nhở dịu dàng dành cho bất kỳ ai đang chênh vênh giữa dòng đời: đôi khi, bạn phải đi qua những lạc lối và mất mát mới thực sự tìm thấy lý do khiến trái tim mình rung động.'
                ]
            ]
        ],
    ];

    private $perPage = 10;

    // Ánh xạ 40 bài viết -> movie_id tương ứng trong bảng movies
    private static $reviewMovieMap = [
        1 => 3,   2 => 2,   3 => 25,  4 => 21,  5 => 8,
        6 => 1,   7 => 5,   8 => 4,   9 => 9,   10 => 10,
        11 => 12, 12 => 14, 13 => 18, 14 => 15, 15 => 23,
        16 => 6,  17 => 20, 18 => 7,  19 => 11, 20 => 13,
        21 => 16, 22 => 19, 23 => 27, 24 => 17, 25 => 22,
        26 => 24, 27 => 26, 28 => 28, 29 => 30, 30 => 29,
        31 => 31, 32 => 32, 33 => 33, 34 => 34, 35 => 35,
        36 => 36, 37 => 37, 38 => 38, 39 => 39, 40 => 40,
    ];

    private function decorate($idx, $r, array $movieMetaMap = []) {
        $id = $idx + 1;
        $r['id'] = $id;
        $type = $r['type'] ?? 'review';
        $prefix = ($type === 'preview') ? '[Preview] ' : '[Review] ';
        if (strpos($r['title'], '[Review]') !== 0 && strpos($r['title'], '[Preview]') !== 0) {
            $r['title'] = $prefix . $r['title'];
        }
        $r['type'] = $type;
        if (empty($r['thumb'])) {
            $r['thumb'] = 'https://picsum.photos/seed/review' . $id . '/480/300';
        }
        $r['likes'] = 120 + (($idx * 37) % 500);
        if ($type === 'preview') {
            $r['views'] = 100 + ((($idx - 30) * 19) % 116);
        } else {
            $r['views'] = 220 + (($idx * 137) % 281);
        }

        $movieId = self::$reviewMovieMap[$id] ?? 0;
        $meta = $movieMetaMap[$movieId] ?? null;
        $r['movie_id'] = $movieId;
        $r['movie_status'] = $meta['status'] ?? 'now_showing';
        $r['release_date'] = $meta['release_date'] ?? '2026-01-01';
        $r['rating'] = $meta['rating'] ?? '8.5';
        return $r;
    }

    // Lấy 4 bài bình luận phim khác
    public function getOtherReviews($currentId, $limit = 4) {
        $others = [];
        foreach ($this->reviews as $idx => $r) {
            $id = $idx + 1;
            if ($id == (int)$currentId) continue;
            $others[] = $this->decorate($idx, $r);
            if (count($others) >= $limit) break;
        }
        return $others;
    }

    public function getTotalPages() {
        return (int)ceil(count($this->reviews) / $this->perPage);
    }

    public function getReviews($page = 1, $type = '', $status = '', $sort = 'newest', array $movies = []) {
        $movieMetaMap = [];
        foreach ($movies as $m) {
            $movieMetaMap[(int)$m['id']] = $m;
        }

        $list = [];
        foreach ($this->reviews as $idx => $r) {
            $item = $this->decorate($idx, $r, $movieMetaMap);
            if ($type !== '' && $item['type'] !== $type) {
                continue;
            }
            if ($status !== '' && $item['movie_status'] !== $status) {
                continue;
            }
            $list[] = $item;
        }

        $today = date('Y-m-d');
        usort($list, function ($a, $b) use ($sort, $today) {
            if ($sort === 'most_viewed') {
                return ($b['views'] <=> $a['views']) ?: ($a['id'] <=> $b['id']);
            }
            if ($sort === 'best_rated') {
                $cmp = ((float)$b['rating']) <=> ((float)$a['rating']);
                return $cmp !== 0 ? $cmp : ($b['likes'] <=> $a['likes']);
            }
            // Mặc định: Mới Nhất — tính ngày khởi chiếu từ hôm nay đổ về 2025
            $da = (string)$a['release_date'];
            $db = (string)$b['release_date'];
            $aInRange = ($da >= '2025-01-01' && $da <= $today) ? 1 : 0;
            $bInRange = ($db >= '2025-01-01' && $db <= $today) ? 1 : 0;
            if ($aInRange !== $bInRange) {
                return $bInRange <=> $aInRange;
            }
            $cmp = strcmp($db, $da);
            return $cmp !== 0 ? $cmp : ($a['id'] <=> $b['id']);
        });

        $totalPages = max(1, (int)ceil(count($list) / $this->perPage));
        $page = max(1, min($page, $totalPages));
        return [
            'items' => array_slice($list, ($page - 1) * $this->perPage, $this->perPage),
            'page' => $page,
            'total_pages' => $totalPages
        ];
    }

    public function getReviewById($id) {
        $idx = (int)$id - 1;
        return isset($this->reviews[$idx]) ? $this->decorate($idx, $this->reviews[$idx]) : null;
    }

    // Lấy 4 bài viết [Review] liên quan cho trang chi tiết phim (tuyệt đối không lấy bài Preview)
    public function getRelatedReviewsForMovie(int $movieId, int $limit = 4): array {
        $matched = [];
        $others = [];
        foreach ($this->reviews as $idx => $r) {
            $item = $this->decorate($idx, $r);
            if (($item['type'] ?? 'review') !== 'review') {
                continue;
            }
            if ((int)$item['movie_id'] === $movieId) {
                $matched[] = $item;
            } else {
                $others[] = $item;
            }
        }
        return array_slice(array_merge($matched, $others), 0, $limit);
    }

    public static function ensureLikesTable(PDO $db): void {
        static $ready = false;
        if ($ready) {
            return;
        }
        $db->exec("
            CREATE TABLE IF NOT EXISTS review_likes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                review_id INT NOT NULL,
                user_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_review_user (review_id, user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $ready = true;
    }

    public function getLikeStats(PDO $db, ?int $userId = null): array {
        self::ensureLikesTable($db);
        $counts = [];
        $rows = $db->query("SELECT review_id, COUNT(*) AS cnt FROM review_likes GROUP BY review_id")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            $counts[(int)$r['review_id']] = (int)$r['cnt'];
        }

        $likedIds = [];
        if ($userId !== null && $userId > 0) {
            $stmt = $db->prepare("SELECT review_id FROM review_likes WHERE user_id = ?");
            $stmt->execute([$userId]);
            foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $rid) {
                $likedIds[(int)$rid] = true;
            }
        }

        return ['counts' => $counts, 'liked_ids' => $likedIds];
    }

    public function addCustomerLike(PDO $db, int $reviewId, int $userId): int {
        self::ensureLikesTable($db);
        $stmt = $db->prepare("INSERT IGNORE INTO review_likes (review_id, user_id) VALUES (?, ?)");
        $stmt->execute([$reviewId, $userId]);

        $cntStmt = $db->prepare("SELECT COUNT(*) FROM review_likes WHERE review_id = ?");
        $cntStmt->execute([$reviewId]);
        return (int)$cntStmt->fetchColumn();
    }
}

