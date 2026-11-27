<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>แจ้งเตือนการประกาศใช้เอกสารใหม่ - Kumwell QMES</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f4f6f8;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333333;
      -webkit-font-smoothing: antialiased;
    }
    .email-container {
      max-width: 650px;
      margin: 30px auto;
      background: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      border: 1px solid #e2e8f0;
    }
    .email-header {
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      color: #ffffff;
      padding: 30px 40px;
      border-bottom: 4px solid #ff9f43;
      text-align: center;
    }
    .email-header h1 {
      margin: 0 0 8px;
      font-size: 22px;
      font-weight: 700;
      color: #ffffff;
      letter-spacing: 0.5px;
    }
    .email-header p {
      margin: 0;
      font-size: 13px;
      color: #cbd5e1;
    }
    .badge-approved {
      display: inline-block;
      background: #10b981;
      color: #ffffff;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 700;
      margin-top: 15px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .email-body {
      padding: 35px 40px;
    }
    .lead-text {
      font-size: 15px;
      line-height: 1.6;
      color: #475569;
      margin-bottom: 25px;
    }
    .doc-card {
      background: #f8fafc;
      border-left: 4px solid #7367f0;
      border-radius: 8px;
      padding: 20px 24px;
      margin-bottom: 25px;
    }
    .doc-row {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      border-bottom: 1px dashed #e2e8f0;
      font-size: 14px;
    }
    .doc-row:last-child {
      border-bottom: none;
    }
    .doc-label {
      font-weight: 600;
      color: #64748b;
      width: 35%;
    }
    .doc-val {
      font-weight: 700;
      color: #1e293b;
      width: 65%;
      text-align: right;
    }
    .departments-box {
      background: #eff6ff;
      border: 1px solid #bfdbfe;
      border-radius: 8px;
      padding: 16px 20px;
      margin-bottom: 25px;
    }
    .departments-title {
      font-weight: 700;
      color: #1e40af;
      font-size: 14px;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
    }
    .dept-pill {
      display: inline-block;
      background: #dbeafe;
      color: #1e40af;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 700;
      margin: 2px 4px 2px 0;
      border: 1px solid #bfdbfe;
    }
    .btn-action {
      display: block;
      width: fit-content;
      margin: 30px auto 10px;
      background: #7367f0;
      color: #ffffff !important;
      text-decoration: none;
      padding: 14px 32px;
      border-radius: 8px;
      font-weight: 700;
      font-size: 15px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(115, 103, 240, 0.35);
    }
    .email-footer {
      background: #f8fafc;
      padding: 25px 40px;
      text-align: center;
      font-size: 12px;
      color: #94a3b8;
      border-top: 1px solid #e2e8f0;
    }
    .email-footer a {
      color: #7367f0;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="email-container">
    <div class="email-header">
      <h1>KUMWELL DCC &amp; QMES INTRANET</h1>
      <p>ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ ISO 9001:2026</p>
      <div class="badge-approved">✓ CEO อนุมัติประกาศใช้เอกสารอย่างเป็นทางการ</div>
    </div>

    <div class="email-body">
      <p class="lead-text">
        เรียน <strong>ผู้จัดการแผนกและเจ้าหน้าที่ทุกหน่วยงานที่เกี่ยวข้อง</strong>,<br><br>
        ศูนย์ควบคุมเอกสารสารสนเทศ (DI / DCC) ขอแจ้งให้ทราบว่า เอกสารหรือสื่อสารสนเทศตามรายการด้านล่างนี้ ได้ผ่านการพิจารณาตรวจสอบความถูกต้องจากเจ้าหน้าที่ DI (Step 1), ตรวจสอบโดย QMR (Step 2) และได้รับการ<strong>อนุมัติประกาศใช้จากประธานเจ้าหน้าที่บริหาร (CEO - Step 3)</strong> เรียบร้อยแล้ว พร้อมส่งต่อให้หน่วยงานเป้าหมายตามมาตรฐาน <strong>SS-MS-04</strong> รับทราบและถือปฏิบัติต่อไป
      </p>

      <div class="doc-card">
        <div class="doc-row">
          <span class="doc-label">เลขที่คำขอ (DAR No.):</span>
          <span class="doc-val">{{ $darNo }}</span>
        </div>
        <div class="doc-row">
          <span class="doc-label">รหัสเอกสาร (Code):</span>
          <span class="doc-val" style="color: #7367f0; font-family: monospace; font-size: 15px;">{{ $docCode }}</span>
        </div>
        <div class="doc-row">
          <span class="doc-label">ชื่อเอกสาร:</span>
          <span class="doc-val">{{ $docName }}</span>
        </div>
        <div class="doc-row">
          <span class="doc-label">ฉบับที่ (Revision):</span>
          <span class="doc-val">Rev. {{ $revNo }}</span>
        </div>
        <div class="doc-row">
          <span class="doc-label">ประเภทเอกสาร:</span>
          <span class="doc-val">{{ $r['doc_type'] ?? 'Quality Document' }}</span>
        </div>
        <div class="doc-row">
          <span class="doc-label">หน่วยงานเจ้าของเอกสาร:</span>
          <span class="doc-val">{{ $r['department'] ?? '-' }}</span>
        </div>
        <div class="doc-row">
          <span class="doc-label">วันที่มีผลบังคับใช้:</span>
          <span class="doc-val" style="color: #10b981;">{{ $effDate }}</span>
        </div>
        @if(!empty($notes))
        <div class="doc-row" style="flex-direction: column; align-items: flex-start;">
          <span class="doc-label" style="width: 100%; margin-bottom: 4px;">บันทึกการแจกจ่าย:</span>
          <span class="doc-val" style="width: 100%; text-align: left; font-weight: normal; color: #475569;">{{ $notes }}</span>
        </div>
        @endif
      </div>

      @if(!empty($targetDepts))
      <div class="departments-box">
        <div class="departments-title">
          📌 หน่วยงานเป้าหมายที่กำหนดให้รับทราบเอกสาร (SS-MS-04):
        </div>
        <div>
          @foreach($targetDepts as $dept)
            <span class="dept-pill">{{ $dept }}</span>
          @endforeach
        </div>
      </div>
      @endif

      @php
        $targetUsers = $r['target_users'] ?? [];
        if (is_string($targetUsers)) {
          $targetUsers = json_decode($targetUsers, true) ?: [];
        }
      @endphp
      @if(!empty($targetUsers))
      <div class="departments-box" style="background: #f0fdf4; border-color: #bbf7d0;">
        <div class="departments-title" style="color: #166534;">
          👤 บุคคลเป้าหมายที่กำหนดให้รับทราบเอกสาร:
        </div>
        <div>
          @foreach($targetUsers as $u)
            <span class="dept-pill" style="background: #dcfce7; color: #166534; border-color: #bbf7d0;">
              {{ $u['name'] ?? ($u['emp_code'] ?? 'User') }} <span style="font-size: 11px; opacity: 0.85;">({{ $u['dept_name'] ?? ($u['email'] ?? '') }})</span>
            </span>
          @endforeach
        </div>
      </div>
      @endif

      <a href="{{ url('/registered-documents') }}" class="btn-action">
        ดูเอกสารฉบับสมบูรณ์ในระบบ Master List
      </a>
      
      <p style="text-align: center; font-size: 13px; color: #64748b; margin-top: 20px;">
        * ขอให้หน่วยงานเป้าหมายข้างต้น ศึกษาทำความเข้าใจและนำไปปฏิบัติอย่างเคร่งครัดตามข้อกำหนดระบบคุณภาพ
      </p>
    </div>

    <div class="email-footer">
      <p style="margin: 0 0 5px;">อีเมลนี้เป็นการแจ้งเตือนอัตโนมัติจากระบบ <strong>Document Information Intranet (QMES)</strong></p>
      <p style="margin: 0;">Kumwell Corporation Public Company Limited | ISO 9001:2026 Compliant</p>
    </div>
  </div>
</body>
</html>

