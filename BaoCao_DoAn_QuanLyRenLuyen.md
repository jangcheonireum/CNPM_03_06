# BÁO CÁO ĐỒ ÁN CÔNG NGHỆ PHẦN MỀM

**ĐỀ TÀI:**
## XÂY DỰNG WEBSITE QUẢN LÝ KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN

---

## MỞ ĐẦU

### 1. Lý do chọn đề tài (Tính cấp thiết)
Đánh giá kết quả rèn luyện là hoạt động định kỳ, bắt buộc và có ý nghĩa quan trọng trong công tác quản lý sinh viên tại các cơ sở giáo dục đại học, cao đẳng. Kết quả rèn luyện không chỉ là căn cứ xác đáng để xét cấp học bổng khuyến khích học tập, xét khen thưởng, kỷ luật, xét tốt nghiệp ra trường mà còn phản ánh đạo đức, lối sống, ý thức tuân thủ pháp luật và trách nhiệm cộng đồng của mỗi sinh viên trong suốt quá trình đào tạo.

Tuy nhiên, tại nhiều trường đại học hiện nay, quy trình đánh giá kết quả rèn luyện vẫn còn thực hiện theo phương thức truyền thống: sinh viên tự chấm trên phiếu giấy hoặc file Excel rời rạc, nộp kèm minh chứng photo tại các buổi họp lớp; ban cán sự lớp tổng hợp thủ công vào biên bản họp; giáo viên chủ nhiệm ký duyệt giấy tờ và phòng Công tác sinh viên (CTSV) tiến hành thu gom, nhập liệu lại toàn bộ vào phần mềm bảng tính chung. Phương thức này bộc lộ rất nhiều hạn chế:
- Tốn kém thời gian, công sức và chi phí in ấn biểu mẫu, hồ sơ giấy tờ.
- Minh chứng đính kèm (giấy chứng nhận, hình ảnh tình nguyện, giấy khen) dễ bị rách nát, thất lạc, khó khăn trong việc lưu trữ và đối chiếu chéo.
- Quá trình tổng hợp điểm số dễ xảy ra nhầm lẫn, cộng điểm vượt khung tối đa của từng tiêu chí theo quy định của Bộ Giáo dục & Đào tạo.
- Tiến độ xét duyệt qua 4 cấp (Sinh viên $\rightarrow$ Cán bộ lớp $\rightarrow$ GVCN $\rightarrow$ Phòng CTSV) khó giám sát; sinh viên bị động, không nắm được thời hạn nộp bài hay quy trình khiếu nại, phúc khảo điểm chính thức.

Xuất phát từ thực tế cấp bách đó, đề tài **"Xây dựng Website Quản lý Kết quả Rèn luyện của Sinh viên"** được lựa chọn nhằm số hóa toàn diện quy trình đánh giá rèn luyện theo từng học kỳ, hỗ trợ 4 vai trò tác nhân (Sinh viên, Cán bộ lớp, Giáo viên chủ nhiệm, Quản trị viên phòng CTSV) làm việc trên một nền tảng web thống nhất, minh bạch, chính xác và an toàn.

### 2. Mục tiêu nghiên cứu
- **Về lý thuyết**: Khảo sát, phân tích quy chế đánh giá điểm rèn luyện của Bộ Giáo dục & Đào tạo (Thông tư 16/2015/TT-BGDĐT); áp dụng quy trình công nghệ phần mềm chuẩn (khảo sát hiện trạng, phân tích yêu cầu nghiệp vụ, thiết kế kiến trúc hệ thống, thiết kế cơ sở dữ liệu quan hệ, cài đặt lập trình và kiểm thử phần mềm).
- **Về thực tiễn**: Xây dựng thành công website quản lý kết quả rèn luyện đáp ứng đầy đủ chu trình nghiệp vụ qua các giai đoạn (Sprint):
  1. *Sprint 1*: Xác thực, đăng nhập và phân quyền 4 vai trò tác nhân; cơ chế bắt buộc đổi mật khẩu lần đầu.
  2. *Sprint 2*: Quản lý khung tiêu chí đánh giá rèn luyện (kiểm soát chặt chẽ quy tắc tổng điểm 100 điểm).
  3. *Sprint 3*: Quản lý đợt đánh giá kèm 4 mốc thời gian độc lập; phân hệ sinh viên tự đánh giá và upload tệp minh chứng.
  4. *Sprint 4*: Quản lý chấm điểm cấp lớp (ngăn chặn tự chấm bài của chính mình); xuất biên bản họp lớp (In/Word `.doc`); phân hệ Giáo viên chủ nhiệm phê duyệt bài và yêu cầu sửa bài (bắt buộc nhập lý do).
  5. *Sprint 5*: Quản lý khiếu nại và phản hồi (phúc khảo điểm chính thức, ghi nhận lịch sử điều chỉnh điểm).
  6. *Sprint 6*: Thống kê phân bố xếp loại sinh viên theo lớp và xuất báo cáo CSV chuẩn định dạng UTF-8 BOM cho Excel.

### 3. Đối tượng và phạm vi nghiên cứu
- **Đối tượng nghiên cứu**: Quy trình nghiệp vụ đánh giá điểm rèn luyện của sinh viên và các luồng thông tin liên quan (khung tiêu chí, đợt đánh giá, phiếu tự chấm, minh chứng số, biên bản họp lớp, phê duyệt, khiếu nại, thống kê xếp loại).
- **Phạm vi nghiên cứu**: Triển khai ứng dụng công nghệ web phục vụ công tác quản lý rèn luyện tại cấp Trường/Khoa/Lớp với 4 nhóm người dùng trọng yếu.

### 4. Phương pháp nghiên cứu
- Phương pháp khảo sát, phân tích hiện trạng quy trình nghiệp vụ thủ công khi chưa có phần mềm.
- Phương pháp phân tích và thiết kế hệ thống theo mô hình hướng đối tượng (UML: Use Case, Activity, State, Sequence) và mô hình dữ liệu quan hệ (ERD).
- Phương pháp lập trình web hướng đối tượng theo kiến trúc Model - View - Controller (MVC) trên nền tảng PHP 8+ thuần hiện đại và hệ quản trị CSDL MariaDB/MySQL.
- Phương pháp kiểm thử hộp đen (Black-box testing) để kiểm tra toàn diện các kịch bản chức năng và nghiệp vụ.

---

## DANH MỤC CÁC HÌNH

- **Hình 1.1**: Giao diện hệ thống quản lý học tập tham khảo (Elearning VinhUni)
- **Hình 2.1**: Biểu đồ Use Case tổng quát hệ thống Quản lý kết quả rèn luyện
- **Hình 2.2**: Biểu đồ Use Case phân hệ Sinh viên
- **Hình 2.3**: Biểu đồ Use Case phân hệ Cán bộ lớp
- **Hình 2.4**: Biểu đồ Use Case phân hệ Giáo viên chủ nhiệm
- **Hình 2.5**: Biểu đồ Use Case phân hệ Quản trị viên (Phòng CTSV)
- **Hình 2.6**: Biểu đồ hoạt động (Activity Diagram) quy trình đánh giá rèn luyện 4 cấp
- **Hình 2.7**: Biểu đồ trạng thái (State Diagram) vòng đời của bài đánh giá rèn luyện
- **Hình 2.8**: Sơ đồ thực thể liên kết (ERD) cơ sở dữ liệu hệ thống
- **Hình 2.9**: Kiến trúc mô hình phân lớp MVC của ứng dụng
- **Hình 3.1**: Cấu trúc thư mục mã nguồn dự án
- **Hình 3.2**: Giao diện Đăng nhập và Đổi mật khẩu bắt buộc lần đầu (Sprint 1)
- **Hình 3.3**: Giao diện Quản lý Khung điểm & Tiêu chí đánh giá (Sprint 2)
- **Hình 3.4**: Giao diện Quản lý Đợt đánh giá và 4 mốc thời hạn (Sprint 3)
- **Hình 3.5**: Giao diện Sinh viên tự đánh giá và upload file minh chứng (Sprint 3)
- **Hình 3.6**: Giao diện Cán bộ lớp chấm điểm & Lập biên bản họp lớp xuất Word (Sprint 4)
- **Hình 3.7**: Giao diện Giáo viên chủ nhiệm duyệt điểm & Yêu cầu chỉnh sửa bài (Sprint 4)
- **Hình 3.8**: Giao diện Quản lý khiếu nại & Cập nhật điểm phúc khảo (Sprint 5)
- **Hình 3.9**: Giao diện Thống kê xếp loại theo lớp & Xuất báo cáo CSV chuẩn Excel (Sprint 6)

---

## DANH MỤC CÁC BẢNG

- **Bảng 1.1**: Dữ liệu minh họa danh sách phân quyền tài khoản khi thực hiện thủ công
- **Bảng 1.2**: Dữ liệu minh họa khung tiêu chí đánh giá rèn luyện trên giấy
- **Bảng 1.3**: Dữ liệu minh họa thông báo đợt đánh giá và thời hạn nộp bài thủ công
- **Bảng 1.4**: Dữ liệu minh họa phiếu tự chấm điểm rèn luyện của sinh viên
- **Bảng 1.5**: Dữ liệu minh họa biên bản họp lớp đánh giá rèn luyện thủ công
- **Bảng 1.6**: Dữ liệu minh họa đơn khiếu nại điểm rèn luyện bằng văn bản giấy
- **Bảng 1.7**: Dữ liệu minh họa bảng tổng hợp thống kê rèn luyện cấp khoa/trường thủ công
- **Bảng 1.8**: Bảng phân rã yêu cầu chức năng - Giao diện Quản trị viên (Phòng CTSV)
- **Bảng 1.9**: Bảng phân rã yêu cầu chức năng - Giao diện Giảng viên (Cố vấn học tập)
- **Bảng 1.10**: Bảng phân rã yêu cầu chức năng - Giao diện Cán bộ lớp (Lớp trưởng)
- **Bảng 1.11**: Bảng phân rã yêu cầu chức năng - Giao diện Sinh viên
- **Bảng 2.1**: Đặc tả Use Case "Tự đánh giá rèn luyện và đính kèm minh chứng"
- **Bảng 2.2**: Đặc tả Use Case "Cán bộ lớp chấm điểm và lập biên bản họp lớp"
- **Bảng 2.3**: Đặc tả Use Case "GVCN duyệt điểm và yêu cầu chỉnh sửa"
- **Bảng 2.4**: Đặc tả Use Case "Xử lý khiếu nại và phúc khảo điểm chính thức"
- **Bảng 2.5 $\rightarrow$ 2.20**: Cấu trúc từ điển dữ liệu 16 bảng CSDL quan hệ hệ thống
- **Bảng 3.1**: Môi trường phần mềm và công nghệ triển khai
- **Bảng 3.2**: Bảng kịch bản kiểm thử (Test Cases) các chức năng chính của hệ thống

---

## MỤC LỤC

- **MỞ ĐẦU** ......................................................................................................... ii
- **DANH MỤC CÁC HÌNH** ................................................................................... iii
- **DANH MỤC CÁC BẢNG** ................................................................................... iv
- **MỤC LỤC** ......................................................................................................... 1
- **CHƯƠNG 1. GIỚI THIỆU BÀI TOÁN QUẢN LÝ KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN** ..... 2
  - 1.1. Mô tả tổng quan bài toán ............................................................................ 2
  - 1.2. Tìm hiểu bài toán quản lý kết quả rèn luyện của sinh viên ................................... 3
    - 1.2.1. Mô tả thông tin tài khoản và phân quyền (Sprint 1) ........................................ 3
    - 1.2.2. Mô tả thông tin tiêu chí đánh giá rèn luyện (Sprint 2) ..................................... 4
    - 1.2.3. Mô tả thông tin đợt đánh giá rèn luyện (Sprint 3) ........................................... 5
    - 1.2.4. Mô tả thông tin đánh giá rèn luyện của sinh viên (Sprint 3) .............................. 6
    - 1.2.5. Mô tả thông tin duyệt đánh giá rèn luyện (Sprint 4) ......................................... 7
    - 1.2.6. Mô tả thông tin khiếu nại và phản hồi (Sprint 5) ............................................. 8
    - 1.2.7. Mô tả thông tin thống kê, báo cáo (Sprint 6) ................................................. 9
  - 1.3. Một số ứng dụng liên quan đến đề tài .......................................................... 10
  - 1.4. Các yêu cầu của hệ thống mới ..................................................................... 11
    - 1.4.1. Yêu cầu chức năng .............................................................................. 11
    - 1.4.2. Yêu cầu phi chức năng ........................................................................ 14
- **CHƯƠNG 2. PHÂN TÍCH VÀ THIẾT KẾ BÀI TOÁN QUẢN LÝ KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN** ... 15
  - 2.1. Phân tích chức năng hệ thống (Use Case Analysis) ........................................ 15
    - 2.1.1. Biểu đồ Use Case tổng quát .................................................................. 15
    - 2.1.2. Biểu đồ Use Case phân rã theo vai trò tác nhân .......................................... 16
    - 2.1.3. Đặc tả các Use Case cốt lõi ................................................................... 17
  - 2.2. Phân tích luồng nghiệp vụ và trạng thái dữ liệu ................................................ 19
    - 2.2.1. Biểu đồ hoạt động quy trình đánh giá 4 cấp ................................................ 19
    - 2.2.2. Vòng đời trạng thái bài đánh giá rèn luyện ............................................. 20
    - 2.2.3. Quy tắc kiểm soát 4 mốc thời hạn độc lập ................................................. 21
  - 2.3. Thiết kế cơ sở dữ liệu quan hệ .................................................................... 22
    - 2.3.1. Mô hình thực thể liên kết (ERD) ........................................................... 22
    - 2.3.2. Cấu trúc chi tiết các bảng dữ liệu ......................................................... 23
    - 2.3.3. Ràng buộc toàn vẹn và an toàn dữ liệu ..................................................... 27
  - 2.4. Thiết kế kiến trúc phần mềm ..................................................................... 28
    - 2.4.1. Kiến trúc phân lớp MVC ..................................................................... 28
    - 2.4.2. Cơ chế Router và Middleware phân quyền ............................................. 29
- **CHƯƠNG 3. XÂY DỰNG WEBSITE QUẢN LÝ KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN** ......... 30
  - 3.1. Môi trường phát triển và công nghệ sử dụng ................................................. 30
    - 3.1.1. Công nghệ phía Server và Database ..................................................... 30
    - 3.1.2. Công nghệ giao diện phía Client ........................................................... 30
    - 3.1.3. Cấu trúc tổ chức mã nguồn ................................................................. 31
  - 3.2. Xây dựng và cài đặt các chức năng chính .................................................... 32
    - 3.2.1. Phân hệ xác thực & quản lý tài khoản (Sprint 1) ......................................... 32
    - 3.2.2. Phân hệ quản lý tiêu chí đánh giá (Sprint 2) ............................................. 33
    - 3.2.3. Phân hệ quản lý đợt và tự đánh giá (Sprint 3) ........................................... 34
    - 3.2.4. Phân hệ duyệt đánh giá & xuất biên bản (Sprint 4) ..................................... 35
    - 3.2.5. Phân hệ khiếu nại, phản hồi & phúc khảo (Sprint 5) ................................... 36
    - 3.2.6. Phân hệ thống kê & xuất báo cáo CSV (Sprint 6) ........................................ 37
    - 3.2.7. Giao diện trải nghiệm và modal xác nhận tương tác ................................... 38
  - 3.3. Kiểm thử hệ thống và đánh giá kết quả ........................................................ 39
    - 3.3.1. Kịch bản và kết quả kiểm thử (Test Cases) ............................................. 39
    - 3.3.2. Đánh giá ưu điểm và hạn chế ............................................................... 41
- **KẾT LUẬN VÀ HƯỚNG PHÁT TRIỂN** ................................................................. 42
- **TÀI LIỆU THAM KHẢO** ..................................................................................... 43

---

## CHƯƠNG 1. GIỚI THIỆU BÀI TOÁN QUẢN LÝ KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN

*Đánh giá kết quả rèn luyện của sinh viên từ lâu đã trở thành một hoạt động giáo dục định kỳ, bắt buộc và có ý nghĩa quan trọng trong các trường đại học nhằm ghi nhận ý thức học tập, đạo đức lối sống và trách nhiệm cộng đồng của người học. Tuy nhiên, tại nhiều cơ sở giáo dục, quy trình tổ chức và quản lý việc đánh giá này vẫn còn được thực hiện theo phương thức thủ công, dẫn đến không ít hạn chế và bất cập. Chương 1 sẽ tập trung giới thiệu tổng quan về bài toán quản lý kết quả rèn luyện, bao gồm việc mô tả quy trình thực hiện khi áp dụng phương pháp thủ công bằng giấy tờ và bảng tính rời rạc, từ đó nêu bật các khó khăn mà phương pháp này mang lại. Đồng thời, chương này cũng giới thiệu một số hệ thống quản lý học tập và đánh giá hiện có, cùng với các yêu cầu và định hướng xây dựng một hệ thống website quản lý kết quả rèn luyện mới, nhằm cải thiện hiệu quả, tối ưu hóa quy trình và khắc phục các nhược điểm hiện tại.*

---

### 1.1. Mô tả tổng quan bài toán

Việc tổ chức đánh giá điểm rèn luyện cho hàng nghìn sinh viên trong mỗi học kỳ là một nhiệm vụ đòi hỏi sự chuẩn bị kỹ lưỡng, quản lý chặt chẽ và tiêu tốn nhiều nguồn lực của nhà trường. Theo quy trình truyền thống khi chưa có phần mềm chuyên dụng, toàn bộ các bước đều dựa vào giấy tờ, hồ sơ photo và trao đổi thủ công:

Vào cuối mỗi học kỳ, Phòng Công tác sinh viên soạn thảo các thông báo, in ấn hàng loạt phiếu tự đánh giá rèn luyện (gồm 5 Điều, 20-30 khoản tiêu chí) và gửi văn bản giấy về các Khoa. Các Khoa tiếp tục chuyển phát đến từng Giáo viên chủ nhiệm (GVCN) và Ban cán sự các lớp. Sinh viên nhận phiếu giấy, tự tích điểm từng mục, tính tổng điểm và tự đi thu thập các loại minh chứng bằng giấy (giấy khen, giấy chứng nhận tham gia hoạt động tình nguyện, biên lai hiến máu, chứng chỉ ngoại khóa...).

Tại buổi họp lớp định kỳ, từng sinh viên phải nộp lại phiếu tự chấm và xòe các giấy tờ minh chứng để Ban cán sự lớp và tập thể lớp đối chiếu, kiểm tra. Ban cán sự lớp tiến hành chấm lại điểm, ghi chép vào Biên bản họp lớp bằng giấy, tổng hợp danh sách điểm của toàn bộ lớp vào một bảng tính Excel tạm thời rồi chuyển cho GVCN ký xác nhận. GVCN xem xét, ký duyệt vào hồ sơ giấy rồi nộp toàn bộ tài liệu về Văn phòng Khoa và Phòng CTSV. Cán bộ Phòng CTSV phải tiếp nhận hàng trăm tập hồ sơ giấy, tự rà soát lại và gõ lại từng con số từ biên bản giấy vào phần mềm bảng tính trung tâm của trường để phân loại xếp loại và công bố điểm.

Quy trình đánh giá thủ công này bộc lộ những hạn chế, khó khăn rất nghiêm trọng:
1. **Áp lực thời gian và chi phí vật chất**: Việc in ấn hàng nghìn tờ phiếu chấm, sao chép tài liệu, lưu trữ các tập hồ sơ minh chứng dày đặc gây tốn kém ngân sách lớn về giấy mực và diện tích kho lưu trữ.
2. **Nguy cơ sai lệch và gian lận điểm số**: Khi tính toán thủ công bằng tay hoặc cộng nhẩm, sinh viên và cán bộ lớp rất dễ cộng nhầm điểm, cộng vượt quá mức điểm trần của từng Điều/Khoản quy định (ví dụ mục tối đa 5 điểm nhưng sinh viên tự cộng 8 điểm). Việc đối chiếu minh chứng bằng giấy diễn ra vội vàng trong các buổi họp lớp đông người nên dễ bỏ sót hoặc chấp nhận minh chứng không hợp lệ.
3. **Thất lạc và hư hỏng minh chứng**: Các giấy tờ xác nhận photo, biên lai gốc rất dễ bị ẩm ướt, rách nát, thất lạc trong quá trình luân chuyển qua nhiều cấp hành chính, dẫn đến việc sinh viên mất quyền lợi chính đáng.
4. **Tiến độ kéo dài và khó kiểm soát thời hạn**: Việc thông báo mốc thời gian bằng văn bản hoặc tin nhắn nhóm dễ bị trôi; không có công cụ nhắc nhở hạn chót khiến nhiều lớp nộp chậm hàng tuần, làm ách tắc tiến độ chung của toàn trường.
5. **Khó khăn trong khiếu nại và phúc khảo**: Khi sinh viên thắc mắc về điểm số chính thức, việc tìm lại tập hồ sơ giấy của học kỳ trước để xem lại phiếu tự chấm và minh chứng cũ vô cùng gian nan, tốn nhiều ngày công tìm kiếm.
6. **Gánh nặng tổng hợp và thống kê**: Cán bộ quản lý phải sao chép dữ liệu thủ công từ nhiều file Excel của các lớp vào bảng tổng, rất dễ phát sinh lỗi nhầm hàng, lệch cột, mất dấu tiếng Việt và không có cơ chế tự động phân loại xếp loại chính xác.

Những khó khăn trên đặt ra yêu cầu cấp thiết về một giải pháp công nghệ thông tin hiện đại nhằm tự động hóa quy trình đánh giá, loại bỏ hoàn toàn hồ sơ giấy, nâng cao tính minh bạch, chính xác và giảm thiểu tối đa nguồn lực quản lý.

---

### 1.2. Tìm hiểu bài toán quản lý kết quả rèn luyện của sinh viên

Để xây dựng hệ thống phần mềm đáp ứng sát thực tế, việc tìm hiểu chi tiết các luồng dữ liệu nghiệp vụ theo từng giai đoạn (Sprint) khi chưa có phần mềm là cơ sở cốt lõi.

#### 1.2.1. Mô tả thông tin tài khoản và phân quyền (Sprint 1)
Quá trình quản lý thông tin tài khoản và nhân sự tham gia đánh giá rèn luyện trong môi trường giáo dục khi chưa có phần mềm thường được thực hiện thủ công bằng cách lập các danh sách rời rạc trên Microsoft Excel.

Các bước chi tiết trong quy trình thủ công:
1. **Thu thập và lưu trữ thông tin nhân sự**: Đầu năm học hoặc đầu học kỳ, phòng Đào tạo và phòng CTSV đối chiếu danh sách sinh viên nhập học, danh sách phân công cố vấn học tập của các Khoa và quyết định công nhận ban cán sự các lớp. Cán bộ văn phòng ghi nhận thông tin vào bảng tính Excel.

*Bảng 1.1: Danh sách theo dõi nhân sự tham gia rèn luyện thủ công trên Excel*
| STT | Mã định danh | Họ và tên | Lớp / Bộ môn | Vai trò | Email liên hệ | Ghi chú quyền hạn |
|:---:|:---:|---|---|:---:|---|---|
| 1 | `AD001` | Nguyễn Văn Quản Trị | Phòng CTSV | Quản trị | `ctsv@truong.edu.vn` | Quản lý chung toàn trường |
| 2 | `GV012` | TS. Trần Thị Giảng Viên | Khoa CNTT | Cố vấn | `gv_tran@truong.edu.vn` | Phụ trách lớp 62KTPM |
| 3 | `SV101` | Lê Văn Lớp Trưởng | 62KTPM | Cán bộ lớp | `sv101@sv.truong.edu.vn` | Chấm điểm lớp, lập biên bản |
| 4 | `SV102` | Hoàng Thị Sinh Viên | 62KTPM | Sinh viên | `sv102@sv.truong.edu.vn` | Tự chấm điểm, nộp minh chứng |

2. **Kiểm tra và cập nhật thông tin**: Khi có sinh viên chuyển lớp, thôi học hoặc thay đổi chức danh ban cán sự, ban chủ nhiệm khoa gửi công văn giấy hoặc email đề nghị điều chỉnh. Nhân viên phòng CTSV mở file Excel để sửa đổi thủ công, rất dễ gây ra hiện tượng không đồng bộ dữ liệu giữa các bộ phận.

#### 1.2.2. Mô tả thông tin tiêu chí đánh giá rèn luyện (Sprint 2)
Khung tiêu chí đánh giá rèn luyện được ban hành dưới dạng văn bản quy định in trên giấy theo Thông tư 16/2015/TT-BGDĐT. Quy định này cấu trúc điểm rèn luyện thành 5 Điều lớn, mỗi Điều chia thành nhiều Khoản nhỏ với thang điểm 100.

Các bước chi tiết trong quy trình thủ công:
1. **Lưu trữ văn bản khung điểm**: Nhà trường ban hành quyết định kèm theo phụ lục bảng tiêu chí. Bảng này quy định rõ điểm chuẩn tối đa của từng Điều và khoảng điểm quy định cho từng hành vi/thành tích của sinh viên.

*Bảng 1.2: Minh họa bảng tiêu chí đánh giá rèn luyện trên văn bản giấy*
| Điều / Khoản | Nội dung tiêu chí rèn luyện | Điểm tối đa | Khung điểm quy định | Phương thức minh chứng giấy |
|:---:|---|:---:|:---:|---|
| **Điều 1** | **Ý thức học tập và nghiên cứu khoa học** | **20** | **0 - 20** | Bảng điểm học tập, giấy báo NCKH |
| 1.1 | Đi học chuyên cần, đúng giờ, không vi phạm quy chế thi | 10 | 0 - 10 | Danh sách điểm danh của lớp |
| 1.2 | Tham gia các câu lạc bộ học thuật, kỳ thi sinh viên giỏi | 5 | 0 - 5 | Giấy chứng nhận tham gia kỳ thi |
| 1.3 | Tinh thần vượt khó, hỗ trợ bạn bè trong học tập | 5 | 0 - 5 | Lớp bình xét tại buổi họp |
| **Điều 2** | **Ý thức chấp hành pháp luật và nội quy nhà trường** | **25** | **0 - 25** | Biên bản của bảo vệ, ký túc xá |
| 2.1 | Không vi phạm nội quy, quy chế ký túc xá và nơi cư trú | 15 | 0 - 15 | Giấy xác nhận tạm trú địa phương |
| 2.2 | Tham gia đầy đủ các buổi sinh hoạt chính trị đầu khóa/năm | 10 | 0 - 10 | Phiếu ký tên điểm danh |
| ... | *(Các điều 3, 4, 5 tương tự tổng đủ 100 điểm)* | ... | ... | ... |

2. **Kiểm tra tính hợp lệ**: Khi soạn thảo tiêu chí thủ công, chuyên viên phải cộng nhẩm tổng điểm các khoản trong từng Điều để đảm bảo không vượt quá điểm trần của Điều, và tổng 5 Điều phải đúng tròn 100 điểm. Khi có sự thay đổi quy định, việc in lại và phát hành văn bản giấy mới rất tốn kém và dễ gây nhầm lẫn giữa các khóa sinh viên.

#### 1.2.3. Mô tả thông tin đợt đánh giá rèn luyện (Sprint 3)
Mỗi năm học gồm 2 học kỳ chính. Để tiến hành chấm điểm, phòng CTSV phải phát hành văn bản kế hoạch tổ chức đợt đánh giá rèn luyện quy định các mốc thời gian thực hiện.

Các bước chi tiết trong quy trình thủ công:
1. **Lập và phát hành thông báo kế hoạch đợt**: Phòng CTSV soạn công văn gửi về các đơn vị, nêu rõ tên đợt, học kỳ áp dụng và 4 mốc thời hạn quan trọng.

*Bảng 1.3: Minh họa các mốc thời hạn trong kế hoạch đánh giá thủ công*
| Mốc tiến độ | Nội dung công việc | Thời gian quy định | Đơn vị / Cá nhân chịu trách nhiệm |
|:---:|---|:---:|---|
| **Mốc 1** | Bắt đầu đợt đánh giá, sinh viên nộp phiếu tự chấm | 01/06/2026 - 15/06/2026 | Toàn bộ sinh viên hệ chính quy |
| **Mốc 2** | Họp lớp, cán bộ lớp chấm điểm & lập biên bản | 16/06/2026 - 22/06/2026 | Ban cán sự lớp, tập thể lớp |
| **Mốc 3** | GVCN kiểm tra hồ sơ, duyệt điểm và ký xác nhận | 23/06/2026 - 30/06/2026 | Cố vấn học tập / GVCN các lớp |
| **Mốc 4** | Khóa sổ toàn trường, phòng CTSV công bố kết quả | 01/07/2026 - 10/07/2026 | Phòng Công tác sinh viên |

2. **Đôn đốc và xử lý trễ hạn**: Do theo dõi thủ công qua giấy tờ hoặc nhắc nhở qua Zalo, nhiều lớp thường xuyên bị trễ hạn họp lớp hoặc GVCN bận công tác chưa ký kịp. Cán bộ quản lý phải gọi điện nhắc nhở từng người rất mất thời gian.

#### 1.2.4. Mô tả thông tin đánh giá rèn luyện của sinh viên (Sprint 3)
Quá trình sinh viên thực hiện đánh giá là khâu tạo lập dữ liệu ban đầu.

Các bước chi tiết trong quy trình thủ công:
1. **Sinh viên điền phiếu tự chấm**: Sinh viên nhận mẫu phiếu in sẵn, dùng bút mực tự ghi điểm số vào cột "Điểm tự chấm".

*Bảng 1.4: Dữ liệu minh họa trên phiếu tự chấm bằng giấy của sinh viên*
| Mã tiêu chí | Tên tiêu chí đánh giá | Điểm tối đa | Sinh viên tự chấm | Giấy tờ minh chứng nộp kèm |
|:---:|---|:---:|:---:|---|
| 1.1 | Chuyên cần học tập, không thi hộ | 10 | 10 | Bảng điểm danh |
| 1.2 | Tham gia NCKH hoặc thi học thuật | 5 | 5 | Bản photo giấy khen NCKH cấp khoa |
| 2.1 | Chấp hành quy chế thi cử, nội quy | 15 | 15 | Không có vi phạm |
| 3.1 | Tham gia Chiến dịch Mùa hè xanh | 8 | 8 | Bản photo giấy chứng nhận tình nguyện |
| 3.2 | Tham gia giải bóng đá trường | 4 | 4 | Bản photo thẻ vận động viên |
| **TỔNG** | **Tổng điểm tự đánh giá** | **100** | **42 / 100** | **Đính kèm 3 bản photo ghim góc phiếu** |

2. **Kiểm tra minh chứng giấy**: Sinh viên gom các tờ giấy khen, giấy xác nhận photo, bấm ghim vào sau phiếu đánh giá rồi nộp trực tiếp cho lớp trưởng tại lớp học. Nếu làm mất giấy tờ gốc, sinh viên không có cách nào đối chiếu lại.

#### 1.2.5. Mô tả thông tin duyệt đánh giá rèn luyện (Sprint 4)
Quy trình xét duyệt cấp lớp và cấp GVCN đảm bảo tính khách quan của kết quả đánh giá.

Các bước chi tiết trong quy trình thủ công:
1. **Họp lớp và cán bộ lớp cho điểm**: Lớp trưởng triệu tập họp lớp. Từng phiếu tự chấm được đọc lên, tập thể lớp cho ý kiến và lớp trưởng dùng bút đỏ ghi điểm vào cột "Điểm lớp chấm". Quá trình này dễ xảy ra tình trạng thiên vị, nể nang bạn bè hoặc chính ban cán sự tự nâng điểm cho bản thân mà không ai kiểm soát.

*Bảng 1.5: Minh họa trích xuất biên bản họp lớp đánh giá rèn luyện bằng giấy*
| STT | Mã sinh viên | Họ và tên sinh viên | Điểm SV tự chấm | Điểm Lớp chấm | Điểm GVCN duyệt | Xếp loại rèn luyện |
|:---:|:---:|---|:---:|:---:|:---:|:---:|
| 1 | SV101 | Lê Văn Lớp Trưởng | 88 | 88 | 86 | Tốt |
| 2 | SV102 | Hoàng Thị Sinh Viên | 92 | 89 | 89 | Tốt |
| 3 | SV103 | Trần Văn Trung | 60 | 58 | 58 | Trung bình |

2. **GVCN xem xét và duyệt bài**: Lớp trưởng nộp tập biên bản kèm xấp phiếu chấm lên GVCN. GVCN kiểm tra ngẫu nhiên một số bài. Nếu thấy trường hợp sinh viên khai điểm khống (ví dụ khai tham gia tình nguyện nhưng không có giấy xác nhận), GVCN phải lấy bút gạch điểm đi, sửa lại bằng tay và gọi sinh viên lên gặp trực tiếp để giải trình. Sau khi thống nhất, GVCN ký tên vào cuối biên bản nộp về Khoa.

#### 1.2.6. Mô tả thông tin khiếu nại và phản hồi (Sprint 5)
Sau khi kết quả được công bố, sinh viên có quyền khiếu nại nếu nhận thấy điểm số bị trừ không thỏa đáng.

Các bước chi tiết trong quy trình thủ công:
1. **Lập đơn khiếu nại bằng giấy**: Sinh viên viết "Đơn đề nghị phúc khảo điểm rèn luyện" bằng tay hoặc in mẫu, nêu rõ nội dung khiếu nại (ví dụ bị trừ điểm ở tiêu chí nào, lý do và bằng chứng bổ sung).

*Bảng 1.6: Minh họa nội dung đơn khiếu nại điểm rèn luyện thủ công*
| Thông tin sinh viên | Tiêu chí khiếu nại | Điểm đã công bố | Điểm đề nghị lại | Lý do và minh chứng nộp kèm |
|---|:---:|:---:|:---:|---|
| **Hoàng Thị Sinh Viên**<br>Mã SV: `SV102`<br>Lớp: `62KTPM` | **Khoản 3.1**:<br>*Tham gia hoạt động tình nguyện* | 0 điểm | 8 điểm | Nộp bổ sung bản chính Giấy chứng nhận tham gia Mùa hè xanh (do hôm họp lớp photo bị mờ). |

2. **Quy trình tiếp nhận và xử lý**: Sinh viên mang đơn nộp tại phòng CTSV. Chuyên viên tiếp nhận ghi vào sổ theo dõi đơn thư, sau đó phải đi lục tìm tập hồ sơ giấy của lớp 62KTPM trong kho lưu trữ, kiểm tra lại phiếu chấm cũ, liên hệ với GVCN để đối chiếu. Nếu chấp thuận, chuyên viên ghi chú bằng bút đỏ vào sổ và mở file Excel tổng để gõ lại điểm mới. Quá trình này thường kéo dài từ 7 đến 15 ngày, gây bức xúc cho sinh viên.

#### 1.2.7. Mô tả thông tin thống kê, báo cáo (Sprint 6)
Khâu cuối cùng là tổng hợp số liệu rèn luyện toàn trường phục vụ công tác khen thưởng học bổng và báo cáo Ban giám hiệu.

Các bước chi tiết trong quy trình thủ công:
1. **Tổng hợp dữ liệu từ các lớp**: Cán bộ phòng CTSV nhận các file Excel rời rạc gửi qua email từ các khoa, thực hiện copy - paste nối dữ liệu lại thành một file lớn gồm hàng chục nghìn dòng.

*Bảng 1.7: Minh họa bảng thống kê xếp loại rèn luyện thủ công theo lớp*
| Tên lớp | Sĩ số | Xuất sắc (90-100) | Tốt (80-89) | Khá (65-79) | Trung bình (50-64) | Yếu (35-49) | Kém (<35) | Điểm TB lớp |
|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| 62KTPM | 45 | 5 | 22 | 15 | 3 | 0 | 0 | 79.4 |
| 62CNTT | 48 | 8 | 20 | 16 | 4 | 0 | 0 | 81.2 |
| **TOÀN TRƯỜNG** | **93** | **13 (14%)** | **42 (45.2%)** | **31 (33.3%)** | **7 (7.5%)** | **0 (0%)** | **0 (0%)** | **80.3** |

2. **Rủi ro sai số**: Do nhập liệu thủ công và sử dụng các hàm Excel cơ bản, chỉ cần sai sót một công thức hoặc nhầm lẫn giữa định dạng dấu chấm và dấu phẩy thập phân là toàn bộ tỷ lệ phần trăm và điểm trung bình bị sai lệch, ảnh hưởng trực tiếp đến kết quả xét học bổng của sinh viên.

---

### 1.3. Một số ứng dụng liên quan đến đề tài

Nhằm rút ra bài học kinh nghiệm và định hình các chức năng hiện đại, quá trình nghiên cứu đã tiến hành khảo sát các hệ thống quản lý học tập và đánh giá trực tuyến đang được triển khai thực tế tại các cơ sở giáo dục đại học.

#### 1. Hệ thống học trực tuyến và quản lý học phần Elearning (Elearning.vinhuni.edu.vn)
- **Đặc điểm**: Nền tảng học trực tuyến hỗ trợ việc tổ chức các lớp học phần, bài kiểm tra, bài giảng điện tử và quản lý tiến độ học tập của sinh viên. Hệ thống tích hợp các công cụ giao bài tập, chấm điểm tự động và phản hồi trực tiếp giữa giảng viên và người học.

```
+-----------------------------------------------------------------------------------+
|  Elearning.vinhuni.edu.vn                                  [Chuông: 3] [User: SV] |
+-----------------------------------------------------------------------------------+
|  [ KHÓA HỌC CỦA TÔI ]                                      |  [ TIN MỚI NHẤT ]    |
|  - Mạng máy tính (DHCL_223_INF30015)       [100% Hoàn thành] |  - Thông báo nộp bài |
|  - Tư tưởng Hồ Chí Minh (DHCL_223_POL10002) [100% Hoàn thành] |  - Lịch thi giữa kỳ  |
+-----------------------------------------------------------------------------------+
```
*Hình 1.1: Mô hình giao diện hệ thống tham khảo (Elearning.vinhuni.edu.vn)*

- **Ưu điểm**: Giao diện trực quan, phân quyền theo tài khoản cá nhân rõ ràng, hỗ trợ nộp file đính kèm trực tuyến.
- **Nhược điểm khi áp dụng vào rèn luyện**: Hệ thống chỉ tập trung vào quản lý học phần chuyên môn (bài tập, điểm thi), chưa có mô hình đánh giá đa cấp (Sinh viên $\rightarrow$ Lớp $\rightarrow$ GVCN), không hỗ trợ cơ chế biên bản họp lớp và không có quy trình phúc khảo điểm theo khung tiêu chí rèn luyện.

#### 2. Cổng thông tin đánh giá rèn luyện sinh viên tại một số trường đại học lớn
- **Đặc điểm**: Một số trường đại học kỹ thuật đã tích hợp mô-đun rèn luyện vào cổng thông tin sinh viên (`portal.edu.vn`). Cho phép sinh viên tích chọn các tiêu chí và xem điểm tổng kết.
- **Hạn chế còn tồn tại**:
  - Giao diện phức tạp, chưa tối ưu trên trình duyệt điện thoại di động (chưa responsive tốt).
  - Khâu đính kèm minh chứng còn sơ sài (chỉ cho phép nhập link Google Drive ngoài, dễ bị chết link hoặc đổi quyền truy cập).
  - Chưa có cơ chế ngăn chặn cán bộ lớp tự chấm điểm bài của chính mình.
  - GVCN khi từ chối bài chưa có ô bắt buộc nhập lý do chi tiết, khiến sinh viên không biết phải sửa đổi phần nào.
  - Khi xuất báo cáo CSV ra Microsoft Excel thường bị lỗi phông chữ tiếng Việt do thiếu tiền tố định dạng UTF-8 BOM.

---

### 1.4. Các yêu cầu của hệ thống mới

Dựa trên việc khảo sát quy trình thủ công và phân tích các hệ thống tham khảo, hệ thống mới được xác định đầy đủ các yêu cầu chức năng và phi chức năng.

#### 1.4.1. Yêu cầu chức năng

Yêu cầu chức năng của hệ thống được phân rã chi tiết theo từng giao diện vai trò tác nhân:

##### 1. GIAO DIỆN QUẢN TRỊ VIÊN (PHÒNG CTSV)
*Bảng 1.8: Phân rã yêu cầu chức năng - Giao diện Quản trị viên*

| STT | Nội dung yêu cầu | Mô tả chi tiết chức năng |
|:---:|---|---|
| 1.1 | Đăng nhập hệ thống | Cho phép quản trị viên đăng nhập bằng tài khoản và mật khẩu được cấp; tự động chuyển hướng đến Dashboard Quản trị. |
| 1.2 | Quản lý khung tiêu chí đánh giá | Xem danh sách các khung điểm; Thêm mới, chỉnh sửa và cấu hình cấu trúc các Điều, Khoản tiêu chí; Tự động kiểm tra tính toàn vẹn (tổng điểm Điều = 100, tổng điểm Khoản = điểm Điều) trước khi cho phép kích hoạt. |
| 1.3 | Quản lý đợt đánh giá rèn luyện | Thiết lập các đợt đánh giá gắn với học kỳ và năm học; Cấu hình độc lập 4 mốc thời hạn (Bắt đầu $\rightarrow$ Hạn SV nộp $\rightarrow$ Hạn Lớp chấm $\rightarrow$ Hạn GVCN duyệt); Tự động khóa các tác vụ khi quá thời hạn. |
| 1.4 | Quản lý người dùng và phân quyền | Xem danh sách người dùng phân trang và tìm kiếm theo họ tên/tài khoản; Thêm mới, cập nhật thông tin tài khoản đồng bộ với hồ sơ Sinh viên hoặc GVCN; Khóa/Mở khóa tài khoản; Đặt lại mật khẩu ngẫu nhiên an toàn. |
| 1.5 | Quản lý khoa và lớp học | Quản lý danh mục Khoa, Lớp học; Phân công Giáo viên chủ nhiệm phụ trách lớp; Bảo đảm không cho đổi lớp của sinh viên khi đã có dữ liệu đánh giá rèn luyện. |
| 1.6 | Quản lý khiếu nại & Phúc khảo điểm | Xem danh sách các đơn khiếu nại đang chờ xử lý; Xem chi tiết đối chiếu 3 cột điểm (SV tự chấm, Lớp chấm, GVCN duyệt) và xem file minh chứng gốc; Nhập điểm điều chỉnh phúc khảo, hệ thống tự động cập nhật tổng điểm, tính lại xếp loại và lưu lịch sử phê duyệt. |
| 1.7 | Thống kê xếp loại & Xuất báo cáo CSV | Xem biểu đồ và bảng thống kê tổng hợp tỷ lệ xếp loại (Xuất sắc, Tốt, Khá, Trung bình, Yếu, Kém) và điểm trung bình theo từng lớp; Xuất file báo cáo `.csv` có mã hóa UTF-8 BOM chuẩn hiển thị tiếng Việt trên Microsoft Excel, ngăn ngừa tấn công CSV Injection. |

##### 2. GIAO DIỆN GIẢNG VIÊN (CỐ VẤN HỌC TẬP / GVCN)
*Bảng 1.9: Phân rã yêu cầu chức năng - Giao diện Giảng viên*

| STT | Nội dung yêu cầu | Mô tả chi tiết chức năng |
|:---:|---|---|
| 2.1 | Đăng nhập hệ thống | Giảng viên đăng nhập tài khoản để vào không gian quản lý lớp chủ nhiệm được phân công. |
| 2.2 | Theo dõi danh sách đánh giá của lớp | Xem bảng tổng hợp trạng thái nộp bài của sinh viên trong lớp theo từng đợt đánh giá; Lọc theo trạng thái (Đã nộp, Lớp đã chấm, Đã duyệt, Cần chỉnh sửa). |
| 2.3 | Duyệt điểm đánh giá chi tiết | Mở chi tiết bài đánh giá của sinh viên, xem điểm tự chấm, điểm lớp chấm, xem các file minh chứng trực tuyến; Cho phép điều chỉnh điểm từng tiêu chí và nhập nhận xét chung. |
| 2.4 | Duyệt hàng loạt bài đánh giá | Cho phép tích chọn nhiều bài đánh giá đã được lớp chấm xong (`class_graded`) và bấm nút "Duyệt đã chọn" để phê duyệt nhanh toàn bộ bài hợp lệ về trạng thái `approved`. |
| 2.5 | Yêu cầu sinh viên chỉnh sửa bài | Khi phát hiện minh chứng không hợp lệ hoặc thiếu trung thực, GVCN bấm "Yêu cầu chỉnh sửa", bắt buộc nhập lý do cụ thể; Hệ thống chuyển bài về trạng thái `need_edit` và gửi thông báo phản hồi cho sinh viên. |
| 2.6 | Xem và in biên bản họp lớp | Xem biên bản họp lớp do cán bộ lớp lập; Kiểm tra thành phần tham dự, ý kiến tập thể lớp và tải file văn bản hoặc in trực tiếp. |

##### 3. GIAO DIỆN CÁN BỘ LỚP (BAN CÁN SỰ / LỚP TRƯỞNG)
*Bảng 1.10: Phân rã yêu cầu chức năng - Giao diện Cán bộ lớp*

| STT | Nội dung yêu cầu | Mô tả chi tiết chức năng |
|:---:|---|---|
| 3.1 | Đăng nhập hệ thống | Đăng nhập với tài khoản cán bộ lớp (có cờ `is_monitor = 1` hoặc quyền lớp trưởng). |
| 3.2 | Giám sát tiến độ nộp bài của lớp | Xem danh sách toàn bộ sinh viên trong lớp, kiểm tra ai đã nộp bài (`submitted`), ai còn lưu nháp (`draft`) hoặc chưa tạo bài để đôn đốc trước hạn chót. |
| 3.3 | Chấm điểm rèn luyện cấp lớp | Mở bài tự chấm của các thành viên trong lớp, đối chiếu minh chứng đính kèm và nhập điểm đánh giá của ban cán sự lớp theo từng tiêu chí; **Ràng buộc nghiệp vụ nghiêm ngặt**: Vô hiệu hóa nút chấm đối với bài của chính mình, đảm bảo tính công tâm khách quan. |
| 3.4 | Lập và xuất biên bản họp lớp | Nhập thông tin buổi họp lớp (Thời gian, địa điểm, thành phần ban cán sự tham dự, ý kiến biểu quyết); Tự động tổng hợp bảng điểm toàn lớp vào biên bản; Cho phép xem chế độ in ấn (`@media print`) hoặc Tải file Word (`.doc`) đúng thể thức hành chính. |
| 3.5 | Chuyển bài lên GVCN duyệt | Sau khi hoàn thành chấm điểm và lập biên bản, bấm gửi duyệt toàn bộ bài đánh giá của lớp lên cho Giáo viên chủ nhiệm. |

##### 4. GIAO DIỆN SINH VIÊN
*Bảng 1.11: Phân rã yêu cầu chức năng - Giao diện Sinh viên*

| STT | Nội dung yêu cầu | Mô tả chi tiết chức năng |
|:---:|---|---|
| 4.1 | Đăng nhập & Đổi mật khẩu bắt buộc | Đăng nhập hệ thống bằng mã sinh viên; Nếu tài khoản có cờ `must_change_password = 1`, hệ thống cưỡng chế chuyển hướng đến màn hình đổi mật khẩu mới (tối thiểu 8 ký tự) trước khi cho phép sử dụng các chức năng khác. |
| 4.2 | Xem thông tin đợt & Hạn nộp bài | Xem danh sách các đợt rèn luyện đang mở, kiểm tra chính xác thời hạn sinh viên tự nộp bài; Xem cảnh báo khi đợt sắp hết hạn. |
| 4.3 | Tự đánh giá điểm rèn luyện | Tích chọn và nhập điểm tự chấm theo bảng tiêu chí; Hệ thống tự động tính tổng điểm và hiển thị xếp loại tạm tính theo thời gian thực; Kiểm tra không cho nhập điểm vượt khung quy định `[min, max]`. |
| 4.4 | Đính kèm tệp minh chứng số | Tải lên các tệp minh chứng (PDF, ảnh JPG, PNG dung lượng $\le 5\text{MB}$); Cho phép xem trước danh sách file đã tải lên và xóa file khi còn trong hạn nộp. |
| 4.5 | Chỉnh sửa bài nộp khi có yêu cầu | Khi bài bị GVCN chuyển về trạng thái `need_edit`, sinh viên nhận được thông báo kèm lý do yêu cầu sửa; Sinh viên được phép mở lại form để sửa điểm, tải bổ sung minh chứng và gửi lại bài. |
| 4.6 | Tra cứu kết quả rèn luyện chính thức | Xem chi tiết bảng điểm rèn luyện cuối cùng (điểm SV tự chấm, điểm Lớp chấm, điểm GVCN duyệt và điểm chính thức sau phúc khảo), nhận xét của GVCN và thông báo xếp loại. |
| 4.7 | Gửi đơn khiếu nại (Phúc khảo điểm) | Cho phép sinh viên gửi khiếu nại đối với toàn bộ bài hoặc chọn đích danh từng tiêu chí cụ thể; Nhập lý do và bằng chứng bổ sung; Chặn không cho gửi khiếu nại trùng lặp khi khiếu nại cũ đang chờ duyệt (`pending`). |

#### 1.4.2. Yêu cầu phi chức năng
1. **Tính bảo mật (Security)**:
   - Mật khẩu người dùng được mã hóa một chiều bằng giải thuật băm tiêu chuẩn công nghiệp `bcrypt` với chi phí tính toán an toàn (`PASSWORD_BCRYPT`).
   - Phòng chống tấn công Cross-Site Request Forgery (CSRF) bằng cơ chế sinh và kiểm tra ngẫu nhiên CSRF Token cho tất cả các HTTP POST request.
   - Chống tấn công SQL Injection thông qua việc sử dụng 100% Prepared Statements (`PDO::prepare`) với tham số liên kết kiểu dữ liệu chặt chẽ.
   - Chống tấn công Session Hijacking và Session Fixation thông qua việc tái tạo định danh phiên (`session_regenerate_id(true)`) ngay sau khi đăng nhập thành công.
   - Thư mục lưu trữ tệp minh chứng (`storage/uploads/evidences/`) được đặt bên ngoài thư mục công khai (`public/`), ngăn chặn hoàn toàn nguy cơ thực thi tệp tin mã độc trực tiếp từ trình duyệt.
   - Phòng chống lỗ hổng CSV Injection trong chức năng xuất báo cáo bằng cách tự động escape các ký tự khởi tạo công thức nguy hiểm (`=`, `+`, `-`, `@`).
2. **Tính toàn vẹn và nhất quán dữ liệu (Data Integrity)**:
   - CSDL được thiết kế chuẩn hóa bậc 3 (3NF) với các ràng buộc khóa chính (`PRIMARY KEY`), khóa ngoại (`FOREIGN KEY ON DELETE CASCADE/RESTRICT`) và ràng buộc miền giá trị `CHECK`.
   - Các điểm số được lưu trữ bằng kiểu dữ liệu số thực chính xác `DECIMAL(5,2)` để không xảy ra sai số làm tròn số học.
   - Sử dụng Database Transaction (`BEGIN TRANSACTION ... COMMIT ... ROLLBACK`) trong các nghiệp vụ phức tạp liên quan đến nhiều bảng đồng thời (ví dụ: tạo tài khoản đồng thời với hồ sơ sinh viên, lưu bài chấm điểm chi tiết cùng lịch sử phê duyệt).
3. **Hiệu năng và khả năng đáp ứng (Performance)**:
   - Thời gian phản hồi của hệ thống đối với các tác vụ thông thường (xem form, nộp bài) $\le 1.5$ giây.
   - Tối ưu hóa câu truy vấn CSDL: sử dụng `COALESCE` và mệnh đề `CASE WHEN` trực tiếp trong SQL để tính toán thống kê phân bố xếp loại, giảm tải tính toán vòng lặp phía PHP.
4. **Tính khả dụng và tương thích giao diện (Usability & Compatibility)**:
   - Giao diện người dùng xây dựng bằng Bootstrap 5, đáp ứng tương thích đa màn hình (Desktop, Tablet, Mobile Responsive).
   - Tích hợp hộp thoại xác nhận chuyên nghiệp (`#confirmOverlay`, `#confirmBox`) cho tất cả các thao tác nhạy cảm (Khóa tài khoản, Reset mật khẩu, Gửi bài, Duyệt bài, Yêu cầu sửa).
   - Hỗ trợ in ấn chuyên dụng qua CSS `@media print` cho màn hình xem biên bản họp lớp và kết quả rèn luyện.

---

## CHƯƠNG 2. PHÂN TÍCH VÀ THIẾT KẾ BÀI TOÁN QUẢN LÝ KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN

*Sau khi đã làm rõ các yêu cầu bài toán và xác định phạm vi nghiệp vụ ở Chương 1, Chương 2 sẽ đi sâu vào giai đoạn phân tích và thiết kế hệ thống theo chuẩn công nghệ phần mềm. Nội dung chương bao gồm: phân tích chức năng thông qua hệ thống biểu đồ Use Case và bảng đặc tả chi tiết; mô hình hóa luồng nghiệp vụ và vòng đời trạng thái của bài đánh giá; thiết kế cơ sở dữ liệu quan hệ với sơ đồ thực thể liên kết (ERD) và từ điển dữ liệu 16 bảng chuẩn hóa; và cuối cùng là thiết kế kiến trúc phân tầng Model - View - Controller (MVC) cùng cơ chế điều hướng bảo mật.*

---

### 2.1. Phân tích chức năng hệ thống (Use Case Analysis)

#### 2.1.1. Biểu đồ Use Case tổng quát
Hệ thống gồm 4 tác nhân chính: **Sinh viên**, **Cán bộ lớp**, **Giáo viên chủ nhiệm** và **Quản trị viên**.

```mermaid
flowchart LR
    subgraph Actors [Tác nhân]
        SV((Sinh viên))
        CBL((Cán bộ lớp))
        GVCN((GVCN))
        AD((Quản trị viên))
    end

    subgraph System [Hệ thống Quản lý Kết quả Rèn luyện]
        UC_Auth([Đăng nhập & Đổi mật khẩu])
        UC_SelfGrade([Tự đánh giá & Upload minh chứng])
        UC_ViewResult([Xem kết quả rèn luyện])
        UC_Complain([Gửi khiếu nại phúc khảo])
        UC_ClassGrade([Chấm điểm cấp lớp])
        UC_ClassMinutes([Lập biên bản họp lớp])
        UC_AdvisorReview([Duyệt điểm & Yêu cầu sửa bài])
        UC_AdminCriteria([Quản lý khung tiêu chí])
        UC_AdminPeriod([Quản lý đợt đánh giá])
        UC_AdminAccount([Quản lý tài khoản & phân quyền])
        UC_AdminReview([Xử lý khiếu nại & phúc khảo])
        UC_AdminStat([Thống kê xếp loại & Xuất CSV])
    end

    SV --> UC_Auth
    SV --> UC_SelfGrade
    SV --> UC_ViewResult
    SV --> UC_Complain

    CBL --> UC_Auth
    CBL --> UC_ClassGrade
    CBL --> UC_ClassMinutes

    GVCN --> UC_Auth
    GVCN --> UC_AdvisorReview
    GVCN --> UC_ClassMinutes

    AD --> UC_Auth
    AD --> UC_AdminCriteria
    AD --> UC_AdminPeriod
    AD --> UC_AdminAccount
    AD --> UC_AdminReview
    AD --> UC_AdminStat
```
*Hình 2.1: Biểu đồ Use Case tổng quát của hệ thống*

#### 2.1.2. Biểu đồ Use Case phân rã theo vai trò
- **Phân hệ Sinh viên**: Bao gồm các chức năng cốt lõi: Đăng nhập $\rightarrow$ Đổi mật khẩu lần đầu $\rightarrow$ Xem đợt rèn luyện $\rightarrow$ Nhập điểm tự chấm $\rightarrow$ Đính kèm tệp minh chứng $\rightarrow$ Nộp bài $\rightarrow$ Theo dõi trạng thái $\rightarrow$ Chỉnh sửa bài khi GVCN yêu cầu $\rightarrow$ Tra cứu kết quả chính thức $\rightarrow$ Tạo đơn khiếu nại/phúc khảo.
- **Phân hệ Cán bộ lớp**: Giám sát tiến độ nộp bài của các thành viên trong lớp $\rightarrow$ Mở bài đánh giá thành viên $\rightarrow$ Xem minh chứng $\rightarrow$ Chấm điểm lớp (hệ thống chặn tự chấm bài mình) $\rightarrow$ Lập biên bản họp lớp $\rightarrow$ Xuất biên bản sang định dạng Word (`.doc`) hoặc in ấn $\rightarrow$ Chuyển bài lên GVCN.
- **Phân hệ Giáo viên chủ nhiệm**: Xem danh sách lớp chủ nhiệm $\rightarrow$ Duyệt chi tiết từng bài nộp $\rightarrow$ Duyệt hàng loạt bài hợp lệ $\rightarrow$ Yêu cầu sinh viên chỉnh sửa bài (nhập lý do bắt buộc) $\rightarrow$ Xem biên bản họp lớp và đóng dấu phê duyệt.
- **Phân hệ Quản trị viên**: Quản lý khung điểm và tiêu chí 100 điểm $\rightarrow$ Quản lý đợt và kiểm soát 4 mốc thời hạn $\rightarrow$ Quản lý tài khoản và gán vai trò $\rightarrow$ Tiếp nhận, đối chiếu 3 cột điểm và giải quyết khiếu nại $\rightarrow$ Thống kê phân bố xếp loại toàn trường $\rightarrow$ Xuất báo cáo CSV chuẩn tiếng Việt.

#### 2.1.3. Đặc tả các Use Case cốt lõi

##### Use Case 1: Tự đánh giá rèn luyện và đính kèm minh chứng
*Bảng 2.1: Đặc tả Use Case Tự đánh giá rèn luyện*

| Thuộc tính | Nội dung chi tiết |
|---|---|
| **Tên Use Case** | Tự đánh giá rèn luyện và đính kèm minh chứng |
| **Tác nhân** | Sinh viên (`student`) |
| **Mục đích** | Cho phép sinh viên tự đánh giá điểm rèn luyện theo các tiêu chí và tải file minh chứng chứng minh. |
| **Tiền điều kiện** | Sinh viên đã đăng nhập thành công; Đợt đánh giá đang trong thời gian cho phép sinh viên nộp bài (`start_at <= now <= student_end_at`). |
| **Hậu điều kiện** | Bản ghi đánh giá được tạo hoặc cập nhật trạng thái `submitted`, điểm từng khoản được lưu vào `evaluation_scores`, file minh chứng lưu vào `evidences`. |
| **Luồng sự kiện chính** | 1. Sinh viên chọn đợt đánh giá đang mở.<br>2. Hệ thống tải cây tiêu chí gồm 5 Điều và các Khoản tiêu chí tương ứng.<br>3. Sinh viên nhập điểm tự chấm cho từng khoản.<br>4. Hệ thống kiểm tra hợp lệ: điểm nhập phải nằm trong đoạn `[min_score, max_score]`.<br>5. Sinh viên chọn các file minh chứng (PDF, JPG, PNG) tải lên.<br>6. Sinh viên bấm "Nộp bài đánh giá".<br>7. Hệ thống lưu điểm, lưu file vào thư mục an toàn, cập nhật trạng thái bài sang `submitted` và thông báo thành công. |
| **Luồng ngoại lệ** | - 4a. Sinh viên nhập điểm vượt quá điểm tối đa: Hệ thống bôi đỏ ô nhập và hiển thị thông báo lỗi, không cho lưu.<br>- 5a. File minh chứng sai định dạng hoặc dung lượng > 5MB: Hệ thống từ chối nhận file và báo lỗi cụ thể.<br>- 6a. Đợt đánh giá đã quá thời hạn `student_end_at`: Hệ thống khóa chức năng nộp bài, chuyển sang chế độ chỉ đọc. |

##### Use Case 2: Cán bộ lớp chấm điểm và lập biên bản họp lớp
*Bảng 2.2: Đặc tả Use Case Cán bộ lớp chấm điểm*

| Thuộc tính | Nội dung chi tiết |
|---|---|
| **Tên Use Case** | Cán bộ lớp chấm điểm và lập biên bản họp lớp |
| **Tác nhân** | Cán bộ lớp (`monitor`) |
| **Mục đích** | Đánh giá lại điểm của các sinh viên trong lớp sau khi họp xét duyệt và xuất văn bản biên bản họp. |
| **Tiền điều kiện** | Cán bộ lớp đăng nhập; Thời gian hiện tại nằm trong hạn lớp chấm (`now <= class_end_at`); Sinh viên đã nộp bài (`submitted`). |
| **Hậu điều kiện** | Cập nhật điểm lớp chấm, trạng thái bài chuyển sang `class_graded`, biên bản họp lớp được lưu vào bảng `class_minutes`. |
| **Luồng sự kiện chính** | 1. Cán bộ lớp vào danh sách sinh viên lớp.<br>2. Chọn một sinh viên đã nộp bài để chấm điểm.<br>3. Hệ thống kiểm tra: nếu tài khoản đang chấm chính là tài khoản của mình (`is_self = true`), hệ thống khóa form và hiện thông báo không được tự chấm.<br>4. Với bài của sinh viên khác: cán bộ lớp xem minh chứng và nhập điểm lớp chấm.<br>5. Bấm "Lưu điểm lớp chấm".<br>6. Sau khi chấm xong cả lớp, cán bộ lớp vào chức năng "Lập biên bản họp lớp", nhập thông tin buổi họp và bấm "Xuất file Word" hoặc "In biên bản". |

---

### 2.2. Phân tích luồng nghiệp vụ và trạng thái dữ liệu

#### 2.2.1. Biểu đồ hoạt động quy trình đánh giá 4 cấp
Quy trình đánh giá vận hành chặt chẽ qua 4 bước nối tiếp:

```mermaid
flowchart TD
    Start([Bắt đầu đợt đánh giá]) --> Step1[Sinh viên tự chấm & Tải minh chứng]
    Step1 --> CheckTime1{Còn trong hạn nộp SV?}
    CheckTime1 -- Có --> SubmitSV[Sinh viên nộp bài: submitted]
    CheckTime1 -- Hết hạn --> LockSV[Hệ thống khóa nộp bài]
    
    SubmitSV --> Step2[Họp lớp & Cán bộ lớp chấm điểm]
    Step2 --> CheckSelf{Có phải bài chính mình?}
    CheckSelf -- Phải --> SkipSelf[Khóa chấm, để GVCN chấm]
    CheckSelf -- Không --> SaveClassScore[Lưu điểm: class_graded]
    
    SaveClassScore --> Step3[GVCN kiểm tra minh chứng & Duyệt bài]
    SkipSelf --> Step3
    Step3 --> DecisionGVCN{Kết quả duyệt GVCN}
    DecisionGVCN -- Hợp lệ --> Approve[Duyệt bài: approved]
    DecisionGVCN -- Nghi ngờ/Sai minh chứng --> Reject[Yêu cầu sửa kèm lý do: need_edit]
    Reject --> Step1
    
    Approve --> Step4[Công bố điểm chính thức: final]
    Step4 --> ComplainCheck{Sinh viên khiếu nại?}
    ComplainCheck -- Có --> AdminReview[Admin đối chiếu minh chứng & Phúc khảo điểm]
    AdminReview --> UpdateFinal[Cập nhật điểm chính thức mới]
    ComplainCheck -- Không --> End([Hoàn tất đợt rèn luyện])
    UpdateFinal --> End
```
*Hình 2.6: Biểu đồ hoạt động (Activity Diagram) quy trình đánh giá rèn luyện*

#### 2.2.2. Vòng đời trạng thái bài đánh giá rèn luyện
Mỗi bài đánh giá rèn luyện trải qua một tập hợp các trạng thái logic xác định:

```mermaid
stateDiagram-v2
    [*] --> draft : Sinh viên khởi tạo bài tự chấm
    draft --> submitted : Sinh viên nộp bài kèm minh chứng
    submitted --> class_graded : Cán bộ lớp chấm xong
    class_graded --> approved : GVCN phê duyệt bài
    class_graded --> need_edit : GVCN yêu cầu sửa (kèm lý do)
    approved --> need_edit : GVCN yêu cầu sửa bổ sung
    need_edit --> submitted : Sinh viên chỉnh sửa và nộp lại
    approved --> final : Hết hạn hoặc Admin chốt điểm
    final --> final : Phúc khảo thành công (cập nhật điểm)
    final --> [*]
```
*Hình 2.7: Biểu đồ trạng thái (State Diagram) của bài đánh giá rèn luyện*

- `draft`: Bài mới khởi tạo hoặc đang lưu nháp, sinh viên có toàn quyền sửa đổi.
- `submitted`: Sinh viên đã gửi nộp chính thức, bài ở trạng thái khóa đối với sinh viên.
- `class_graded`: Cán bộ lớp đã chấm xong các tiêu chí và lưu điểm.
- `need_edit`: GVCN từ chối do minh chứng không đạt, bắt buộc nhập lý do; sinh viên được mở quyền chỉnh sửa lại.
- `approved`: GVCN đã phê duyệt chính thức.
- `final`: Điểm số được chốt công nhận, dùng làm căn cứ xếp loại và xét học bổng.

#### 2.2.3. Quy tắc kiểm soát 4 mốc thời hạn độc lập
Để đảm bảo trật tự hành chính, hệ thống kiểm soát 4 mốc thời gian tăng dần:
$$\text{start\_at} \le \text{student\_end\_at} \le \text{class\_end\_at} \le \text{advisor\_end\_at}$$

- Khi $\text{now} > \text{student\_end\_at}$: Sinh viên không thể nộp bài mới hay chỉnh sửa tệp minh chứng.
- Khi $\text{now} > \text{class\_end\_at}$: Cán bộ lớp không thể can thiệp điểm của lớp.
- Khi $\text{now} > \text{advisor\_end\_at}$: Đợt rèn luyện tự động đóng khâu xét duyệt của giảng viên; toàn bộ quyền kiểm soát chuyển về Quản trị viên phòng CTSV.

---

### 2.3. Thiết kế cơ sở dữ liệu quan hệ

#### 2.3.1. Mô hình thực thể liên kết (ERD)
Cơ sở dữ liệu của hệ thống được xây dựng trên chuẩn mực quan hệ, bao gồm 16 bảng dữ liệu liên kết chặt chẽ:

```mermaid
erDiagram
    ROLES ||--o{ USERS : "has"
    FACULTIES ||--o{ CLASSES : "manages"
    USERS ||--o| ADVISORS : "profile"
    CLASSES ||--o{ ADVISORS : "assigned_to"
    CLASSES ||--o{ STUDENTS : "belongs_to"
    USERS ||--o| STUDENTS : "profile"
    
    SEMESTERS ||--o{ EVALUATION_PERIODS : "occurs_in"
    CRITERIA_FRAMEWORKS ||--o{ EVALUATION_PERIODS : "applies"
    CRITERIA_FRAMEWORKS ||--o{ CRITERIA_CATEGORIES : "contains"
    CRITERIA_CATEGORIES ||--o{ CRITERIA_ITEMS : "details"
    
    EVALUATION_PERIODS ||--o{ EVALUATIONS : "conducts"
    STUDENTS ||--o{ EVALUATIONS : "evaluated"
    
    EVALUATIONS ||--o{ EVALUATION_SCORES : "scores"
    CRITERIA_ITEMS ||--o{ EVALUATION_SCORES : "graded_for"
    
    EVALUATIONS ||--o{ EVIDENCES : "proves"
    CRITERIA_ITEMS ||--o{ EVIDENCES : "attached_to"
    
    EVALUATIONS ||--o{ APPROVALS : "logs"
    USERS ||--o{ APPROVALS : "performed_by"
    
    EVALUATIONS ||--o{ COMPLAINTS : "appeals"
    CRITERIA_ITEMS ||--o{ COMPLAINTS : "item_appealed"
    
    CLASSES ||--o{ CLASS_MINUTES : "records"
    EVALUATION_PERIODS ||--o{ CLASS_MINUTES : "for_period"
```
*Hình 2.8: Sơ đồ thực thể liên kết (ERD) của hệ thống*

#### 2.3.2. Cấu trúc chi tiết các bảng dữ liệu chính

##### 1. Bảng `users` (Tài khoản người dùng)
Lưu trữ thông tin xác thực tập trung của toàn bộ tác nhân trong hệ thống.
- `id` (INT, PK, Auto Increment)
- `username` (VARCHAR(50), Unique): Tên đăng nhập (mã sinh viên hoặc mã cán bộ).
- `password_hash` (VARCHAR(255)): Mật khẩu mã hóa Bcrypt an toàn.
- `role_id` (INT, FK `roles.id`): Vai trò người dùng (1: Admin, 2: Advisor, 3: Monitor, 4: Student).
- `full_name` (VARCHAR(100)): Họ và tên đầy đủ.
- `email` (VARCHAR(100), Unique): Thư điện tử liên hệ.
- `phone` (VARCHAR(20)): Số điện thoại.
- `status` (ENUM('active', 'inactive', 'locked')): Trạng thái tài khoản.
- `must_change_password` (TINYINT(1), Default 1): Cờ cưỡng chế đổi mật khẩu ở lần đăng nhập đầu tiên.
- `created_at`, `updated_at` (DATETIME).

##### 2. Bảng `students` (Hồ sơ sinh viên)
- `id` (INT, PK)
- `user_id` (INT, FK `users.id`, Unique)
- `student_code` (VARCHAR(20), Unique): Mã số sinh viên.
- `class_id` (INT, FK `classes.id`): Lớp sinh hoạt chuyên ngành.
- `is_monitor` (TINYINT(1), Default 0): Đánh dấu sinh viên là ban cán sự lớp (Lớp trưởng).

##### 3. Bảng `criteria_frameworks` (Khung điểm rèn luyện)
- `id` (INT, PK)
- `name` (VARCHAR(150)): Tên khung điểm (ví dụ: "Khung rèn luyện chuẩn ĐH Chính quy 2026").
- `total_max_score` (DECIMAL(5,2), Default 100.00): Tổng điểm tối đa bắt buộc.
- `is_active` (TINYINT(1), Default 0): Trạng thái kích hoạt áp dụng.

##### 4. Bảng `criteria_categories` (Điều / Nhóm tiêu chí lớn)
- `id` (INT, PK)
- `framework_id` (INT, FK `criteria_frameworks.id` ON DELETE CASCADE)
- `code` (VARCHAR(20)): Mã điều (ví dụ: `DIEU_1`, `DIEU_2`...).
- `name` (VARCHAR(255)): Tên điều rèn luyện.
- `max_score` (DECIMAL(5,2)): Điểm trần tối đa của Điều (tổng các điều = 100).
- `sort_order` (INT): Thứ tự hiển thị.

##### 5. Bảng `criteria_items` (Khoản tiêu chí chi tiết)
- `id` (INT, PK)
- `category_id` (INT, FK `criteria_categories.id` ON DELETE CASCADE)
- `code` (VARCHAR(20)): Mã khoản (ví dụ: `1.1`, `1.2`, `2.1`...).
- `content` (TEXT): Nội dung tiêu chí rèn luyện cụ thể.
- `max_score` (DECIMAL(5,2)): Điểm tối đa được chấm cho khoản.
- `min_score` (DECIMAL(5,2), Default 0.00): Điểm tối thiểu (hỗ trợ điểm âm nếu là tiêu chí phạt).
- `requires_evidence` (TINYINT(1), Default 0): Cờ bắt buộc phải có file minh chứng đính kèm.

##### 6. Bảng `evaluation_periods` (Đợt đánh giá rèn luyện)
- `id` (INT, PK)
- `name` (VARCHAR(150)): Tên đợt (ví dụ: "Đánh giá rèn luyện Học kỳ 2 Năm học 2025 - 2026").
- `semester_id` (INT, FK `semesters.id`)
- `framework_id` (INT, FK `criteria_frameworks.id`)
- `start_at` (DATETIME): Thời điểm mở đợt.
- `student_end_at` (DATETIME): Hạn cuối sinh viên nộp bài.
- `class_end_at` (DATETIME): Hạn cuối cán bộ lớp chấm điểm.
- `advisor_end_at` (DATETIME): Hạn cuối GVCN duyệt bài.
- `status` (ENUM('upcoming', 'active', 'closed')): Trạng thái đợt đánh giá.

##### 7. Bảng `evaluations` (Bài đánh giá rèn luyện)
- `id` (INT, PK)
- `period_id` (INT, FK `evaluation_periods.id`)
- `student_id` (INT, FK `students.id`)
- `self_total_score` (DECIMAL(5,2), Default 0.00): Tổng điểm sinh viên tự chấm.
- `class_total_score` (DECIMAL(5,2), Nullable): Tổng điểm cán bộ lớp chấm.
- `advisor_total_score` (DECIMAL(5,2), Nullable): Tổng điểm GVCN duyệt.
- `final_score` (DECIMAL(5,2), Nullable): Điểm chính thức cuối cùng (sau phúc khảo).
- `rating` (ENUM('Xuat sac', 'Tot', 'Kha', 'Trung binh', 'Yeu', 'Kem'), Nullable): Xếp loại rèn luyện.
- `status` (ENUM('draft', 'submitted', 'class_graded', 'approved', 'need_edit', 'final')): Trạng thái tiến trình.
- `advisor_note` (TEXT, Nullable): Nhận xét hoặc lý do yêu cầu chỉnh sửa của GVCN.
- `submitted_at`, `finalized_at` (DATETIME).

##### 8. Bảng `evaluation_scores` (Điểm chi tiết từng tiêu chí)
- `id` (INT, PK)
- `evaluation_id` (INT, FK `evaluations.id` ON DELETE CASCADE)
- `item_id` (INT, FK `criteria_items.id`)
- `self_score` (DECIMAL(5,2), Default 0.00)
- `class_score` (DECIMAL(5,2), Nullable)
- `advisor_score` (DECIMAL(5,2), Nullable)
- `final_score` (DECIMAL(5,2), Nullable)
- Unique Key: `(evaluation_id, item_id)`

##### 9. Bảng `evidences` (Tệp tin minh chứng số)
- `id` (INT, PK)
- `evaluation_id` (INT, FK `evaluations.id` ON DELETE CASCADE)
- `item_id` (INT, FK `criteria_items.id`)
- `file_path` (VARCHAR(255)): Đường dẫn lưu trữ an toàn trong `storage/uploads/evidences/`.
- `file_name` (VARCHAR(255)): Tên file gốc người dùng tải lên.
- `file_type` (VARCHAR(50)): Định dạng tệp (mime type: `application/pdf`, `image/jpeg`...).
- `file_size` (INT): Kích thước file tính theo Byte.

##### 10. Bảng `complaints` (Đơn khiếu nại và phúc khảo điểm)
- `id` (INT, PK)
- `evaluation_id` (INT, FK `evaluations.id` ON DELETE CASCADE)
- `item_id` (INT, FK `criteria_items.id`, Nullable): Khoản tiêu chí khiếu nại (hoặc NULL nếu khiếu nại toàn bài).
- `reason` (TEXT): Lý do khiếu nại của sinh viên.
- `status` (ENUM('pending', 'approved', 'rejected'), Default 'pending'): Trạng thái xử lý.
- `admin_response` (TEXT, Nullable): Phản hồi giải thích của Quản trị viên.
- `resolved_by` (INT, FK `users.id`, Nullable): Chuyên viên xử lý.
- `resolved_at` (DATETIME, Nullable).

---

### 2.4. Thiết kế kiến trúc phần mềm

Hệ thống được tổ chức theo kiến trúc Model - View - Controller (MVC) chuẩn mực, phân tách rõ ràng trách nhiệm giữa các tầng:

```
               +-------------------------------------------------------+
               |                  NGƯỜI DÙNG / CLIENT                  |
               +-------------------------------------------------------+
                                  |                 ^
             HTTP Request (POST/GET)               HTML / CSS / JS
                                  v                 |
+--------------------------------------------------------------------------------------+
| BỘ ĐIỀU HƯỚNG & LÕI HỆ THỐNG (Router & Core Middleware)                              |
| - Kiểm tra CSRF Token | Kiểm tra Authentication Session | Kiểm tra Quyền truy cập    |
+--------------------------------------------------------------------------------------+
                                  |
                                  v
+--------------------------------------------------------------------------------------+
| TẦNG BỘ ĐIỀU KHIỂN (Controllers)                                                     |
| - AuthController   : Đăng nhập, đăng xuất, cưỡng chế đổi mật khẩu                   |
| - StudentController: Tự chấm điểm, nộp bài, upload minh chứng, gửi khiếu nại        |
| - ClassController  : Chấm điểm lớp, kiểm tra chống tự chấm, lập & xuất biên bản      |
| - AdvisorController: Duyệt điểm cá nhân/hàng loạt, trả bài yêu cầu sửa              |
| - AdminController  : Quản lý tiêu chí, đợt, tài khoản, đối chiếu phúc khảo, xuất CSV|
+--------------------------------------------------------------------------------------+
         |                     |                                     ^
     Gọi Model             Gọi View                               Trả dữ liệu
         v                     v                                     |
+------------------+  +-------------------------------------+  +-----------------------+
| TẦNG MÔ HÌNH     |  | TẦNG GIAO DIỆN (Views)               |  | TẦNG DỮ LIỆU (Database|
| (Models)         |  | - layouts/ (Header, Footer, Navbar) |  | & Storage)            |
| - User, Student  |  | - admin/   (Dashboard, Stats, ...)  |  | - MariaDB / MySQL     |
| - Evaluation     |  | - advisor/ (Review, Classes, ...)   |  | - storage/uploads/    |
| - Period, Review |  | - student/ (Assessment, Results...) |  |   (Minh chứng số)     |
| - Complaint      |  | - views/auth/ (Login, Password...)  |  |                       |
+------------------+  +-------------------------------------+  +-----------------------+
```
*Hình 2.9: Mô hình kiến trúc phân tầng MVC của ứng dụng*

---

## CHƯƠNG 3. XÂY DỰNG WEBSITE QUẢN LÝ KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN

*Sau quá trình phân tích yêu cầu nghiệp vụ và thiết kế kiến trúc toàn diện ở Chương 2, Chương 3 sẽ trình bày chi tiết kết quả xây dựng, cài đặt và kiểm thử website quản lý kết quả rèn luyện của sinh viên trong thực tế. Nội dung chương bao gồm: giới thiệu môi trường phần mềm và cấu trúc mã nguồn dự án; thuyết minh chi tiết cách thức hiện thực hóa các phân hệ chức năng tương ứng với 6 giai đoạn Sprint (từ Sprint 1 đến Sprint 6); và cuối cùng là tổng kết các kịch bản kiểm thử hộp đen (Test Cases) thực tế trên hệ thống để chứng minh tính đúng đắn, an toàn và ổn định của ứng dụng.*

---

### 3.1. Môi trường phát triển và công nghệ sử dụng

#### 3.1.1. Công nghệ phía Server và Database
*Bảng 3.1: Môi trường phần mềm và công nghệ triển khai*

| Thành phần | Công nghệ / Phần mềm sử dụng | Phiên bản | Mục đích sử dụng trong đề tài |
|---|---|---|---|
| **Hệ điều hành** | Microsoft Windows 11 / Linux | 64-bit | Môi trường máy chủ và máy trạm phát triển |
| **Web Server** | Apache HTTP Server (XAMPP stack) | 2.4.58 | Máy chủ tiếp nhận và phục vụ các yêu cầu HTTP |
| **Ngôn ngữ Server** | PHP (Native Modern) | 8.2.12 | Xử lý logic nghiệp vụ, điều hướng MVC, bảo mật |
| **Hệ quản trị CSDL**| MariaDB / MySQL | 10.4.32 | Lưu trữ cơ sở dữ liệu quan hệ, thực thi truy vấn thống kê |
| **Giao tiếp CSDL** | PHP Data Objects (PDO) | Chuẩn PHP | Đảm bảo tính trừu tượng hóa và Prepared Statements |
| **Frontend Framework**| Bootstrap | 5.3.2 | Thiết kế giao diện lưới Responsive và các components |
| **Scripting Client**| JavaScript (Vanilla ES6) | Tiêu chuẩn | Tính toán điểm thời gian thực, xử lý modal xác nhận |
| **Quản lý mã nguồn**| Git & GitHub | 2.45+ | Kiểm soát phiên bản và lưu trữ kho mã nguồn |

#### 3.1.2. Cấu trúc tổ chức mã nguồn
Mã nguồn dự án được tổ chức khoa học theo mô hình MVC tách biệt:
```
CNPM_DoAn/
├── config/             # Tệp cấu hình hệ thống (database.php, app.php, menu.php)
├── controllers/        # Các Controller xử lý nghiệp vụ (Admin, Student, Advisor, Class, Auth)
├── core/               # Lõi hệ thống (Router, Controller, Model, Database PDO, Auth Session)
├── database/           # Kịch bản CSDL (schema.sql - cấu trúc 16 bảng, seed.sql - dữ liệu mẫu)
├── helpers/            # Thư viện hàm trợ giúp (csrf, upload, score, view, session, format)
├── models/             # Các Model tương tác dữ liệu (User, Student, Evaluation, Period, Complaint)
├── public/             # Thư mục công khai truy cập từ web (index.php, css/style.css, js/main.js)
├── storage/            # Thư mục lưu trữ an toàn (uploads/evidences/, exports/)
└── views/              # Giao diện người dùng phân chia theo vai trò (admin, advisor, student, auth)
```

---

### 3.2. Xây dựng và cài đặt các chức năng chính

Hệ thống được xây dựng và hoàn thiện trọn vẹn theo từng Sprint nghiệp vụ:

#### 3.2.1. Phân hệ xác thực & quản lý tài khoản (Sprint 1)
- **Cơ chế xác thực an toàn**: Sử dụng hàm `password_verify` đối chiếu mã băm Bcrypt. Khi người dùng nhập sai, hệ thống sử dụng thuật toán băm giả lập (dummy hash) để duy trì thời gian phản hồi đồng nhất, ngăn chặn kỹ thuật tấn công đo thời gian (Timing Attack).
- **Cưỡng chế đổi mật khẩu lần đầu**: Sau khi người dùng đăng nhập thành công, Middleware kiểm tra trường `must_change_password`. Nếu có giá trị bằng `1`, hệ thống lập tức chuyển hướng cưỡng chế sang trang `views/auth/change-password.php` và chặn mọi quyền truy cập tính năng khác cho đến khi người dùng nhập mật khẩu mới thỏa mãn độ dài tối thiểu 8 ký tự.
- **Quản lý tài khoản**: Cho phép Quản trị viên tạo tài khoản mới với cơ chế giao dịch CSDL (Transaction): đồng thời ghi nhận vào bảng `users` và bảng hồ sơ chi tiết (`students` hoặc `advisors`). Tính năng reset mật khẩu tự động tạo chuỗi mật khẩu ngẫu nhiên tạm thời và kích hoạt lại cờ `must_change_password = 1`.

#### 3.2.2. Phân hệ quản lý tiêu chí đánh giá (Sprint 2)
- **Kiểm soát logic khung điểm 100 điểm**: Hàm nghiệp vụ `framework_problems()` trong Model tự động duyệt toàn bộ cây tiêu chí và kiểm tra 2 điều kiện bắt buộc:
  1. Tổng điểm tối đa của các Điều trong khung phải đúng bằng 100.00 điểm: $\sum \text{category.max\_score} = 100$.
  2. Tổng điểm tối đa của các Khoản trong mỗi Điều phải đúng bằng điểm của Điều đó: $\sum \text{item.max\_score} = \text{category.max\_score}$.
- Khung điểm chỉ được phép chuyển trạng thái kích hoạt (`is_active = 1`) khi không còn bất kỳ cảnh báo vi phạm logic nào.

#### 3.2.3. Phân hệ quản lý đợt và tự đánh giá (Sprint 3)
- **Kiểm soát 4 mốc thời hạn**: Khi Admin tạo hoặc chỉnh sửa đợt đánh giá trong `AdminController::periodSave`, hệ thống kiểm tra logic thời gian tăng dần. Đợt đã có dữ liệu làm bài của sinh viên sẽ bị khóa chức năng đổi khung điểm và khóa thao tác xóa để bảo vệ toàn vẹn dữ liệu.
- **Phân hệ sinh viên tự chấm**:
  - Giao diện `views/student/assessment-form.php` hiển thị cây tiêu chí rõ ràng, hiển thị khoảng điểm cho phép `[min, max]`.
  - JavaScript tự động cộng dồn điểm từng Điều và tổng điểm toàn bài theo thời gian thực khi sinh viên gõ điểm, đồng thời hiển thị mức xếp loại dự kiến.
- **Upload tệp minh chứng an toàn**:
  - Kiểm tra MIME type thực tế bằng `finfo_file`, chỉ chấp nhận PDF và ảnh (`image/jpeg`, `image/png`).
  - Đổi tên tệp ngẫu nhiên bằng chuỗi băm 32 ký tự hex kết hợp định dạng thời gian để tránh trùng lặp và ngăn chặn tấn công ghi đè file.
  - Lưu trữ tệp trong `storage/uploads/evidences/` ngoài webroot; chỉ phục vụ tải file qua Controller sau khi đã kiểm tra quyền sở hữu bài đánh giá.

#### 3.2.4. Phân hệ duyệt đánh giá & xuất biên bản (Sprint 4)
- **Chấm điểm cấp lớp & Ngăn chặn tự chấm**:
  - Trong danh sách sinh viên của lớp, hệ thống kiểm tra cờ `is_self` giữa tài khoản cán bộ lớp đang đăng nhập và sinh viên trong danh sách. Nếu trùng khớp, hệ thống ẩn nút chấm điểm và hiển thị thông báo "Bài của bạn do GVCN chấm trực tiếp", ngăn chặn tuyệt đối tình trạng cán bộ lớp tự nâng điểm cho chính mình.
- **Xuất biên bản họp lớp đa định dạng**:
  - Tự động thống kê số lượng sinh viên tham gia, số sinh viên vắng mặt, tổng hợp điểm từng bạn vào bảng biên bản họp lớp.
  - Cung cấp tính năng "Xem bản in" tối ưu hóa cho lệnh In/Lưu PDF thông qua CSS `@media print`.
  - Cung cấp tính năng "Tải file Word" sinh tệp `.doc` đúng chuẩn văn bản hành chính với đầy đủ quốc hiệu, tiêu ngữ và phần chữ ký của đại diện lớp và GVCN.
- **GVCN duyệt điểm & Yêu cầu chỉnh sửa bài**:
  - GVCN có thể duyệt chi tiết từng bài hoặc sử dụng tính năng "Duyệt đã chọn" để duyệt hàng loạt các bài đã được lớp chấm xong.
  - Khi phát hiện bài đánh giá có minh chứng không đạt yêu cầu, GVCN bấm "Yêu cầu chỉnh sửa" và **bắt buộc phải nhập lý do cụ thể** vào ô `advisor_note`. Hệ thống cập nhật trạng thái bài về `need_edit`, lưu vết vào bảng `approvals` và gửi thông báo hiển thị nổi bật trên màn hình của sinh viên để sửa lại bài.

#### 3.2.5. Phân hệ khiếu nại, phản hồi & phúc khảo (Sprint 5)
- **Cơ chế gửi khiếu nại của Sinh viên**:
  - Sinh viên chỉ được gửi khiếu nại khi bài đã được GVCN duyệt (`approved` hoặc `final`).
  - Sinh viên có thể khiếu nại toàn bài hoặc chọn đích danh từng Khoản tiêu chí cụ thể.
  - Kiểm tra qua hàm `Complaint::hasPending`: chặn không cho gửi khiếu nại mới nếu đang có khiếu nại khác của cùng tiêu chí đó đang chờ xử lý (`pending`).
- **Quy trình phúc khảo của Quản trị viên**:
  - Giao diện `views/admin/complaint-review.php` hiển thị song song 3 cột điểm (SV tự chấm, Lớp chấm, GVCN duyệt) kèm đường dẫn mở trực tiếp các file minh chứng gốc của sinh viên để đối chiếu.
  - Khi Admin đồng ý khiếu nại và nhập điểm phúc khảo mới: hệ thống tự động cập nhật điểm của khoản tiêu chí trong `evaluation_scores`, tính lại tổng điểm cuối cùng, tự động cập nhật lại xếp loại rèn luyện theo thang chuẩn, chuyển trạng thái bài về `final` và ghi nhận lịch sử phê duyệt của Admin.

#### 3.2.6. Phân hệ thống kê & xuất báo cáo CSV (Sprint 6)
- **Truy vấn thống kê tối ưu bằng SQL**:
  - Sử dụng hàm gộp `COALESCE` kết hợp mệnh đề `CASE WHEN` trực tiếp trong câu lệnh SQL để đếm chính xác số lượng từng loại xếp loại (Xuất sắc, Tốt, Khá, Trung bình, Yếu, Kém) và tính điểm trung bình của từng lớp:
    ```sql
    SELECT c.id, c.code, c.name,
           COUNT(e.id) AS total_evaluated,
           COALESCE(SUM(CASE WHEN e.rating = 'Xuat sac' THEN 1 ELSE 0 END), 0) AS count_excellent,
           COALESCE(SUM(CASE WHEN e.rating = 'Tot' THEN 1 ELSE 0 END), 0) AS count_good,
           COALESCE(SUM(CASE WHEN e.rating = 'Kha' THEN 1 ELSE 0 END), 0) AS count_fair,
           COALESCE(SUM(CASE WHEN e.rating = 'Trung binh' THEN 1 ELSE 0 END), 0) AS count_average,
           COALESCE(SUM(CASE WHEN e.rating = 'Yeu' THEN 1 ELSE 0 END), 0) AS count_weak,
           COALESCE(SUM(CASE WHEN e.rating = 'Kem' THEN 1 ELSE 0 END), 0) AS count_poor,
           ROUND(AVG(e.final_score), 2) AS avg_score
    FROM classes c
    LEFT JOIN students s ON s.class_id = c.id
    LEFT JOIN evaluations e ON e.student_id = s.id AND e.period_id = :period_id AND e.status = 'final'
    GROUP BY c.id;
    ```
  - Loại bỏ hoàn toàn lỗi hiển thị `NULL` khi một lớp học chưa có sinh viên nào hoàn tất bài đánh giá.
- **Xuất CSV chuẩn định dạng Microsoft Excel**:
  - Gửi chuỗi Byte Order Mark (UTF-8 BOM: `\xEF\xBB\xBF`) vào đầu luồng xuất tệp CSV, giúp Microsoft Excel trên hệ điều hành Windows nhận diện ngay bảng mã UTF-8 và hiển thị tiếng Việt có dấu chuẩn xác 100%, không bị vỡ font.
  - Xử lý làm sạch chuỗi (sanitize) để ngăn chặn lỗ hổng Formula/CSV Injection đối với các ô chứa dữ liệu văn bản.

#### 3.2.7. Giao diện trải nghiệm và modal xác nhận tương tác
- **Hộp thoại xác nhận tương tác tùy biến (Custom Confirmation Modal)**:
  - Tích hợp thành phần `#confirmOverlay` và `#confirmBox` trong tệp `public/js/main.js` đồng bộ với `public/css/style.css`.
  - Thay thế các hộp thoại `window.confirm()` mặc định đơn điệu của trình duyệt bằng modal giao diện hiện đại có hiệu ứng chuyển cảnh mượt mà.
  - Mọi nút bấm mang thuộc tính `data-confirm` (như: Khóa tài khoản, Đặt lại mật khẩu, Nộp bài rèn luyện, Duyệt bài, Yêu cầu sửa, Từ chối khiếu nại) đều kích hoạt modal xác nhận trước khi thực thi, tránh tuyệt đối các thao tác bấm nhầm gây mất dữ liệu.

---

### 3.3. Kiểm thử hệ thống và đánh giá kết quả

#### 3.3.1. Kịch bản và kết quả kiểm thử (Test Cases)
*Bảng 3.2: Kịch bản kiểm thử các chức năng chính của hệ thống*

| STT | Tên ca kiểm thử | Điều kiện và Dữ liệu thử nghiệm | Kết quả kỳ vọng | Kết quả thực tế | Kết luận |
|:---:|---|---|---|---|:---:|
| **TC-01** | Đăng nhập tài khoản | Nhập username `admin`, password đúng | Đăng nhập thành công, chuyển hướng vào Dashboard Quản trị viên | Chuyển đúng trang chủ vai trò | **ĐẠT** |
| **TC-02** | Bắt buộc đổi mật khẩu | Tài khoản có `must_change_password=1` đăng nhập | Bị chặn mọi trang khác, chuyển hướng về trang đổi mật khẩu | Chuyển đúng trang đổi mật khẩu | **ĐẠT** |
| **TC-03** | Kiểm tra độ dài mật khẩu mới | Nhập mật khẩu mới chỉ có 6 ký tự | Báo lỗi mật khẩu phải từ 8 ký tự trở lên, không cho lưu | Báo lỗi đỏ tại form | **ĐẠT** |
| **TC-04** | Kiểm tra logic tổng khung điểm | Tạo khung có tổng 5 điều bằng 95 điểm | Báo lỗi tổng điểm khung phải bằng 100, chặn kích hoạt khung | Chặn kích hoạt thành công | **ĐẠT** |
| **TC-05** | Nhập điểm tự chấm vượt khung | Khoản tiêu chí tối đa 5 điểm, sinh viên nhập 8 điểm | Báo lỗi điểm không hợp lệ, không cho lưu bài | Báo lỗi và khóa nút nộp | **ĐẠT** |
| **TC-06** | Upload tệp minh chứng sai định dạng | Chọn tệp script `.php` hoặc file thực thi `.exe` | Hệ thống kiểm tra MIME type và từ chối lưu tệp | Chặn thành công qua `finfo` | **ĐẠT** |
| **TC-07** | Ngăn cán bộ lớp tự chấm bài mình | Cán bộ lớp mở bài đánh giá của chính tài khoản mình | Khóa form chấm điểm, hiện thông báo không được tự chấm | Khóa form, GVCN chấm trực tiếp | **ĐẠT** |
| **TC-08** | GVCN yêu cầu sửa bài bắt buộc lý do | GVCN bấm "Yêu cầu sửa" nhưng bỏ trống ô lý do | Báo lỗi bắt buộc nhập lý do, không chuyển trạng thái bài | Báo lỗi yêu cầu nhập nội dung | **ĐẠT** |
| **TC-09** | Chặn gửi khiếu nại trùng lặp | Gửi khiếu nại cho khoản tiêu chí đang ở trạng thái `pending` | Báo lỗi khiếu nại đang chờ xử lý, không cho tạo thêm | Chặn trùng thành công | **ĐẠT** |
| **TC-10** | Phúc khảo và cập nhật điểm | Admin duyệt khiếu nại và nhập điểm phúc khảo mới | Điểm khoản cập nhật, tổng điểm và xếp loại tự động tính lại đúng | Điểm và xếp loại cập nhật tức thì | **ĐẠT** |
| **TC-11** | Xuất báo cáo CSV mở bằng Excel | Bấm nút "Tải báo cáo CSV" tại trang Thống kê | Tải về file `.csv` mở bằng Microsoft Excel hiển thị đúng tiếng Việt | Tiếng Việt rõ nét nhờ UTF-8 BOM | **ĐẠT** |
| **TC-12** | Modal xác nhận hành động nhạy cảm | Bấm nút "Khóa tài khoản" hoặc "Reset mật khẩu" | Hiển thị modal xác nhận tùy biến; bấm "Đồng ý" mới gửi request | Modal hiển thị chuẩn xác | **ĐẠT** |

#### 3.3.2. Đánh giá ưu điểm và hạn chế
- **Ưu điểm nổi bật**:
  1. Quy trình đánh giá bám sát 100% nghiệp vụ thực tế tại các trường đại học, phân quyền 4 cấp rõ ràng, bảo đảm tính công bằng và minh bạch.
  2. Logic nghiệp vụ chặt chẽ: kiểm soát nghiêm ngặt 4 mốc thời gian, kiểm soát khung 100 điểm, cơ chế ngăn cán bộ lớp tự chấm điểm bài của mình.
  3. Cơ chế bảo mật vững chắc: CSRF token toàn diện, mã hóa Bcrypt, tải file an toàn ngoài webroot, Prepared Statements chống SQL Injection.
  4. Trải nghiệm người dùng tốt: tự tính tổng điểm và xếp loại tức thì bằng JS, modal xác nhận tương tác trực quan, giao diện tương thích thiết bị di động, xuất file Word và CSV chuẩn xác.
- **Hạn chế còn tồn tại**:
  1. Hệ thống hiện hoạt động độc lập, chưa kết nối trực tiếp qua API với cơ sở dữ liệu đào tạo của nhà trường để tự động lấy điểm trung bình học tập cho tiêu chí 1.
  2. Chưa tích hợp hệ thống gửi thông báo tự động qua Email hoặc tin nhắn Zalo/SMS khi đến hạn nộp bài hoặc khi bài bị yêu cầu sửa.

---

## KẾT LUẬN VÀ HƯỚNG PHÁT TRIỂN

### 1. Kết quả đạt được
Sau thời gian nghiên cứu và triển khai, đề tài **"Xây dựng Website Quản lý Kết quả Rèn luyện của Sinh viên"** đã hoàn thành toàn bộ các mục tiêu đặt ra:
- **Về mặt nghiệp vụ**: Đã số hóa thành công quy trình đánh giá rèn luyện sinh viên 4 cấp độ (Sinh viên $\rightarrow$ Cán bộ lớp $\rightarrow$ GVCN $\rightarrow$ Quản trị viên phòng CTSV), giải quyết triệt để các tồn tại của phương thức quản lý hồ sơ giấy truyền thống.
- **Về mặt công nghệ**: Xây dựng ứng dụng web hoàn chỉnh theo kiến trúc MVC mạch lạc, sử dụng PHP 8+ hiện đại kết hợp cơ sở dữ liệu quan hệ MariaDB/MySQL với 16 bảng chuẩn hóa, bảo đảm tính toàn vẹn và an toàn thông tin theo các tiêu chuẩn OWASP.
- **Về tính ứng dụng**: Hệ thống đã được kiểm thử toàn diện qua 12 kịch bản Test Cases thực tế với tỷ lệ đạt 100%, sẵn sàng đưa vào triển khai thử nghiệm tại các Khoa và Nhà trường.

### 2. Hướng phát triển trong tương lai
Để hệ thống ngày càng hoàn thiện và đáp ứng tốt hơn yêu cầu thực tế, các hướng phát triển tiếp theo bao gồm:
1. **Tích hợp liên thông dữ liệu Đào tạo**: Xây dựng API kết nối với Cổng thông tin đào tạo (Edusoft / S-Portal) để tự động trích xuất điểm trung bình chung học tập (GPA) và tình trạng nợ học phí vào bảng điểm rèn luyện.
2. **Phân hệ thông báo đa kênh**: Tích hợp dịch vụ gửi thông báo qua Email tự động (PHPMailer / SendGrid) hoặc qua ứng dụng nhắn tin (Telegram Bot, Zalo ZNS) để nhắc nhở hạn chót và thông báo trạng thái phê duyệt bài.
3. **Chữ ký số điện tử**: Nghiên cứu ứng dụng chữ ký số cá nhân cho Giáo viên chủ nhiệm và Trưởng phòng CTSV trên biên bản họp lớp và quyết định công nhận điểm rèn luyện.
4. **Phát triển ứng dụng di động (Mobile App)**: Xây dựng ứng dụng di động hỗ trợ sinh viên chụp ảnh minh chứng và nộp bài rèn luyện trực tiếp trên điện thoại thông minh.

---

## TÀI LIỆU THAM KHẢO

1. **Bộ Giáo dục và Đào tạo** (2015), *Thông tư số 16/2015/TT-BGDĐT ban hành Quy chế đánh giá kết quả rèn luyện của người học được đào tạo trình độ đại học hệ chính quy*, Hà Nội.
2. **Đại học Vinh**, *Cổng thông tin đào tạo trực tuyến Elearning VinhUni*, [https://elearning.vinhuni.edu.vn](https://elearning.vinhuni.edu.vn).
3. **Robin Nixon** (2021), *Learning PHP, MySQL & JavaScript: With jQuery, CSS & HTML5*, 6th Edition, O'Reilly Media.
4. **The PHP Group**, *PHP 8 Documentation, PDO and Secure Coding Standards*, [https://www.php.net/manual/en/](https://www.php.net/manual/en/).
5. **Oracle Corporation**, *MySQL 8.0 Reference Manual: Optimization and Data Integrity*, [https://dev.mysql.com/doc/refman/8.0/en/](https://dev.mysql.com/doc/refman/8.0/en/).
6. **Mark Otto, Jacob Thornton & Bootstrap Team**, *Bootstrap 5.3 Documentation and Responsive Component Guidelines*, [https://getbootstrap.com/docs/5.3/](https://getbootstrap.com/docs/5.3/).
7. **OWASP Foundation** (2021), *OWASP Top 10 Web Application Security Risks: Injection, Broken Access Control and Cryptographic Failures*, [https://owasp.org/www-project-top-ten/](https://owasp.org/www-project-top-ten/).
