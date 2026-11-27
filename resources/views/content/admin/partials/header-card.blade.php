{{--
  Reusable Admin Page Header Card (ตรงตามดีไซน์รูปที่ 2: header-card)
  Parameters:
    - $title (string): ชื่อหน้าหลัก เช่น 'จัดการข้อมูลผู้ใช้และกำหนดสิทธิ์ (User Management)'
    - $subtitle (string|null): คำอธิบายฟังก์ชันหน้าเว็บ
    - $icon (string): ชื่อ Tabler icon เช่น 'ti tabler-users'
    - $iconBg (string): สีพื้นหลัง icon avatar เช่น 'bg-primary', 'bg-warning', 'bg-danger', 'bg-info', 'bg-dark'
    - $badgeText (string|null): ข้อความ badge ฝั่งขวา เช่น 'ผู้ใช้งาน 227 คน'
    - $badgeClass (string|null): สไตล์ badge เช่น 'text-primary bg-label-primary border border-primary-subtle'
    - $actions (slot/html|null): ปุ่มคำสั่งด้านขวา (ถ้ามี)
--}}
<style>
  .admin-header-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.1rem 1.4rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
  }
  .admin-header-card .page-main-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #2f2b3d;
    letter-spacing: -0.2px;
  }
  .admin-header-card .page-sub-title {
    font-size: 0.78rem;
    color: #82868b;
    margin-left: 2.35rem;
  }
  .admin-header-card .header-badge {
    font-size: 0.8rem;
    font-weight: 500;
    padding: 0.45rem 1rem;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    white-space: nowrap;
  }
</style>

<div class="admin-header-card mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title">
        <span class="avatar avatar-sm {{ $iconBg ?? 'bg-primary' }} rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="{{ $icon ?? 'ti tabler-settings' }} fs-5"></i>
        </span>
        <span>{{ $title }}</span>
      </h4>
      @if(!empty($subtitle))
        <div class="page-sub-title">
          {!! $subtitle !!}
        </div>
      @endif
    </div>
    
    <div class="d-flex align-items-center gap-2 flex-wrap">
      @if(!empty($badgeText))
        <span class="header-badge {{ $badgeClass ?? 'bg-label-primary text-primary border border-primary-subtle' }}">
          @if(!empty($badgeIcon))
            <i class="{{ $badgeIcon }} fs-6"></i>
          @endif
          <span>{!! $badgeText !!}</span>
        </span>
      @endif

      @if(isset($actions))
        {!! $actions !!}
      @endif
    </div>
  </div>
</div>
