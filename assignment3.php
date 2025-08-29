<?php
$students = [
    ['stdNo'=>'20003','stdName'=>'Ahmed Ali','stdEmail'=>'ahmed@gmail.com','stdGAP'=>88.7],
    ['stdNo'=>'30304','stdName'=>'Mona Khalid','stdEmail'=>'mona@gmail.com','stdGAP'=>78.5],
    ['stdNo'=>'10002','stdName'=>'Bilal Hmaza','stdEmail'=>'bilal@gmail.com','stdGAP'=>98.7],
    ['stdNo'=>'10005','stdName'=>'Said Ali','stdEmail'=>'said@gmail.com','stdGAP'=>98.7],
    ['stdNo'=>'10007','stdName'=>'Mohammed Ahmed','stdEmail'=>'mohamed@gmail.com','stdGAP'=>98.7],
];
$total = count($students);
?>

<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>جدول الطلاب</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --main-purple: #87CEFA;
      --text-dark: #2f3345;
      --muted: #8a8da6; 
    }

    body {
      background: var(--main-purple);
      font-family: "Segoe UI", Tahoma, Arial, "Cairo", sans-serif;
      color: var(--text-dark);
      padding: 36px 12px;
    }

    .card-custom {
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(20,20,50,0.2);
      border: 0;
      background: #fff;
      max-width: 900px;
      margin: 0 auto;
      
    }

    .card-title {
      margin: 0 0 20px 0;
      text-align: center;
      color: var(--main-purple);
      font-weight: 700;
      font-size: 20px;
    }

    .count-badge {
      font-size: 0.95rem;
      background: var(--main-purple);
      color: #fff;
      border-radius: 8px;
      padding: 6px 10px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    .table-responsive{
      border-radius: 12px !important;
    }

    table.table {
      border-collapse: collapse;
      width: 100%;
      
    }

    thead th {
      background: var(--main-purple) !important;
      color: #fff;
      font-weight: 700;
      padding: 12px 18px;
      text-align: right;
      font-size: 14px;
      color:#f7f7f7 !important;
    }

    tbody tr {
      background: #fff;
      transition: background .15s ease;
    }
    tbody tr:hover {
      background: #f7f7f7;
    }

    tbody td {
      padding: 12px 18px;
      font-size: 14px;
      color: var(--text-dark);
    }

    .student-name { font-weight: 700; }
    .student-email { color: var(--muted); font-size: 13px; }
  </style>
</head>
<body>
  <div class="container py-0">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="card card-custom p-4">
          <h4 class="card-title">قائمة الطلاب</h4>

          <div class="d-flex justify-content-center mb-3">
            <span class="count-badge">عدد الطلاب: <?php echo $total; ?></span>
          </div>

          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>رقم الطالب</th>
                  <th>اسم الطالب</th>
                  <th>البريد الإلكتروني</th>
                  <th>المعدل التراكمي</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($students as $index => $s): ?>
                  <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo $s['stdNo']; ?></td>
                    <td><span class="student-name"><?php echo $s['stdName']; ?></span></td>
                    <td><a href="mailto:<?php echo $s['stdEmail']; ?>" class="student-email"><?php echo $s['stdEmail']; ?></a></td>
                    <td><?php echo $s['stdGAP']; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</body>
</html>
