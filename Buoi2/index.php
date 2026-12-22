<?php
$students =[
    ['name'=>'Nguyễn Văn A', 'class'=>'CNTT25', 'A11'=> 7.5, 'A12'=> 8.5, 'A2'=> 8],
    ['name'=>'Nguyễn Văn B', 'class'=>'CNTT25', 'A11'=> 6.5, 'A12'=> 7, 'A2'=> 9],
    ['name'=>'Nguyễn Văn C', 'class'=>'CNTT25','A11'=> 8.5, 'A12'=> 8.5, 'A2'=> 7],
    ['name'=>'Nguyễn Văn D', 'class'=>'CNTT25','A11'=> 5.5, 'A12'=> 6.5, 'A2'=> 7],
    ['name'=>'Nguyễn Văn E', 'class'=>'CNTT25','A11'=> 6.5, 'A12'=> 7.5, 'A2'=> 7],

];
function TinhDiem(float $A11, float $A12, float $A2): float{
    return round($A11*0.3 + $A12*0.3 + $A2*0.4 ,2);
}
function PhanLoai(float $cuoiKy): string{
    if($cuoiKy >=8 ){
        return 'Giỏi';
    }elseif($cuoiKy >=7){
        return 'Khá';
    }elseif($cuoiKy>=5){
        return 'Trung Bình';
    }
    return 'Yếu';
}
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Bảng điểm sinh viên</title>
        
    </head>
    <body>
        <div >
            <h1>Bảng điểm tổng kết sinh viên</h1>
            <table border = "1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ và tên</th>
                        <th>Lớp</th>
                        <th>Lần 1 (30%)</th>
                        <th>Lần 2 (30%)</th>
                        <th>KTHP (40%)</th>
                        <th>Điểm tổng kết</th>
                        <th>Phân loại</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $index => $student): ?>
                        <?php
                        $cuoiKy = TinhDiem(
                            $student['A11'],
                            $student['A12'],
                            $student['A2']
                        );
                        $rank = PhanLoai($cuoiKy);
                       
                        ?>
                        <tr>
                             <td><?= $index + 1 ?></td>
                             <td><?= e($student['name']) ?></td>
                        <td><?= e($student['class']) ?></td>
                        <td><?= number_format($student['A11'], 1) ?></td>
                        <td><?= number_format($student['A12'], 1) ?></td>
                        <td><?= number_format($student['A2'], 1) ?></td>
                        <td><strong><?= number_format($cuoiKy, 2) ?></strong></td>
                        <td><?= e($rank) ?></td>
                        </tr>
                        <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </body>
</html>