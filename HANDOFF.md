# Temple Market — AI Handoff

เอกสารนี้ใช้ส่งต่องานให้ AI หรือผู้พัฒนาคนถัดไป เช่น Claude ให้เริ่มงานต่อจากสถานะจริงได้โดยไม่ต้องเดาประวัติ

อัปเดตล่าสุด: 2026-12-23 03:02 UTC
โปรเจกต์: Temple Market / Wat Florida Dhammaram
โฟลเดอร์ทำงาน: `/Applications/XAMPP/xamppfiles/htdocs/ProjectWFD/Temple_Market`

## สถานะปัจจุบัน

- Production: [https://www.floridatemplemarket.org/](https://www.floridatemplemarket.org/)
- Staging: [https://staging.floridatemplemarket.org/](https://staging.floridatemplemarket.org/)
- Production และ staging deploy จาก Git ผ่าน Plesk สำเร็จแล้ว
- Health ทั้งสองระบบตอบ `status: ok` และ `db: ok`
- ชุดทดสอบล่าสุดผ่าน `144 / 144`
- ฟีเจอร์ Gallery autoplay ผ่าน smoke test แล้ว:
  - เริ่มต้นแสดง `กำลังเล่นภาพ` พร้อมไอคอนหยุด
  - เมื่อกดแสดง `หยุดภาพแล้ว` พร้อมไอคอนเล่น
  - กดซ้ำกลับเป็น `กำลังเล่นภาพ`
  - `aria-label` เปลี่ยนเป็น `หยุดภาพ` / `เล่นภาพต่อ`
- สถานะการทำงาน: พร้อมใช้งานบน production ไม่มีงานแก้เร่งด่วนค้างอยู่

## Commit ล่าสุด

```text
7d74d5f Add AI handoff documentation
fa48eb9 Fix gallery pause state styling
c57e2dd Show gallery autoplay state
646f426 Add gallery autoplay controls
efeadd4 Add warm section backgrounds and ambient motion
90cc9eb Improve public UX accessibility and copy
```

ทั้ง `origin/main` และ `origin/staging` อยู่ที่ `7d74d5f` แล้ว โดย commit ที่มีการเปลี่ยนแปลงหน้าเว็บล่าสุดคือ `fa48eb9` เอกสารฉบับนี้ไม่มีการเปลี่ยนแปลงระบบหน้าเว็บ

หมายเหตุ: local branch ชื่อ `staging` อาจยังค้างอยู่ที่ commit เก่า แต่ remote `origin/staging` เป็นเวอร์ชันล่าสุด ให้ใช้ `main` หรือ pull จาก remote ก่อนทำงานต่อ

## งานที่ทำไปแล้ว

### Gallery และรูปภาพ

- เพิ่ม/จัดการรูป Gallery จากบรรยากาศงาน
- รองรับ caption และ alt text
- ปรับ Gallery mosaic ให้รูปใหญ่หมุนอัตโนมัติ
- เพิ่มปุ่มหยุด/เล่นที่เห็นสถานะชัดเจน
- หยุดชั่วคราวเมื่อ hover หรือ focus และเคารพ `prefers-reduced-motion`
- ปรับ lightbox และการควบคุมรูปภาพให้ใช้งานด้วย keyboard ได้

### UI/UX และ Accessibility

- ปรับข้อความ public page ให้ชัดเจนขึ้น
- เพิ่ม focus state และ semantic labels
- ปรับพื้นหลัง section ให้มีมิติและบรรยากาศอบอุ่น
- เพิ่ม ambient motion แบบไม่รบกวนการอ่าน
- ปรับ featured shop cards, รูปหลายรูป, read more และปุ่มติดต่อ

### ระบบและการทดสอบ

- รองรับ schema ฐานข้อมูลรุ่นเก่าใน Gallery
- ปรับ admin ให้ใช้งานได้ก่อน migration thumbnail
- แก้ compatibility ของ test บน PHP รุ่นใหม่
- ทดสอบ migration, auth, booking, gallery, image optimizer, SEO, LINE และ PDF แล้ว

## ไฟล์สำคัญของงานล่าสุด

- `resources/views/public/home/index.php` — markup ของ Gallery และปุ่มสถานะ
- `assets/js/public.js` — autoplay, pause/resume, hover/focus pause
- `assets/css/public.css` — รูปแบบปุ่มและสถานะที่แสดงบนหน้าเว็บ
- `resources/lang/th.php` — ข้อความภาษาไทย
- `resources/lang/en.php` — ข้อความภาษาอังกฤษ
- `tests/run.php` — test runner

## วิธีเริ่มงานต่อ

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/ProjectWFD/Temple_Market
git switch main
git pull --ff-only origin main
git status --short
php -l resources/views/public/home/index.php
node --check assets/js/public.js
php tests/run.php
```

ก่อนแก้ไฟล์ ให้ดูสถานะและ diff ก่อนเสมอ:

```bash
git status --short
git diff
git log --oneline -15
```

หลังแก้เสร็จ:

```bash
git diff --check
git add <เฉพาะไฟล์ที่เกี่ยวข้อง>
git commit -m "คำอธิบายการเปลี่ยนแปลง"
git push origin main
git push origin main:staging
```

## ขั้นตอน deploy ผ่าน Plesk

1. Production: เปิด Plesk Git repository ของ `floridatemplemarket.org` แล้วกด `Pull now` จาก branch `main`
2. Staging: เปิด Plesk Git repository ของ `staging.floridatemplemarket.org` แล้วกด `Pull now` จาก branch `staging`
3. รอข้อความ `Deployment task has completed`
4. ตรวจเว็บจริงและ `/health` ทั้งสองโดเมน

อย่ารัน migration production หรือแก้ข้อมูลจริงโดยอัตโนมัติ หากงานนั้นไม่ได้ระบุชัดเจนและยังไม่ได้ตรวจ migration ที่จะรัน

## สิ่งที่ต้องระวัง

- ห้ามใส่ password, API key, `.env`, SSH private key หรือข้อมูลบัตรลงในเอกสารส่งต่องาน
- ไฟล์ที่มีการแก้ไขอยู่ก่อนแล้วและต้องรักษาไว้:
  - `storage/.htaccess`
  - `uploads/.htaccess`
  - `vendor/phpqrcode/tools/merge.sh`
  - `vendor/tFPDF/font/unifont/NotoSansThai-Bold.ttf`
  - `vendor/tFPDF/font/unifont/NotoSansThai-Regular.ttf`
  - `.claude/`
- `php tests/run.php` อาจแสดงคำเตือน PHP 8.5 เรื่อง `ReflectionProperty::setAccessible()` และ `ReflectionMethod::setAccessible()` แต่ผลทดสอบยังผ่านครบ
- อย่าใช้ `git reset --hard` หรือ checkout ทับไฟล์ dirty โดยไม่ได้รับอนุญาต

## Prompt สำหรับส่งให้ AI ตัวถัดไป

คัดลอกข้อความนี้พร้อมแนบไฟล์ `HANDOFF.md`:

> อ่าน `HANDOFF.md` และตรวจ `git status`, `git log` ก่อนเริ่มงาน ห้ามเดาหรือทำซ้ำงานที่ระบุว่าเสร็จแล้ว รักษาไฟล์ dirty ที่มีอยู่ ตรวจและทดสอบทุกการแก้ไขตามคำสั่งในเอกสาร ถ้าจะ deploy ให้รายงาน commit, environment, smoke test และ health result อย่างชัดเจนก่อนจบงาน ห้ามเปิดเผยหรือแก้ secrets โดยไม่จำเป็น

## วิธีอัปเดตเอกสารนี้

ทุกครั้งที่มีงานสำคัญ ให้เพิ่มข้อมูล 4 อย่างในไฟล์นี้:

1. ทำอะไรไปและแก้ไฟล์ไหน
2. commit hash อะไร
3. ทดสอบอะไร ผลเป็นอย่างไร
4. deploy ไป environment ใดแล้ว และยังมีงานค้างอะไร
