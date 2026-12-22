# Victus People · WordPress theme and content guide

ธีม WordPress สำหรับหน้าแรกและหน้ารายละเอียดบริการภาษาอังกฤษทั้งห้า โดย [Yoh Dev](https://yoh-dev.space/) ภาพและกราฟิกจากแบบอยู่ในชุดติดตั้ง

## ติดตั้งบน WordPress

1. ใช้ WordPress 6.6 ขึ้นไปและ PHP 7.4 ขึ้นไป เปิดใช้ **Advanced Custom Fields PRO 6.5+** สำหรับ Options Page, Flexible Content, Gallery และ Repeater และติดตั้ง **Fluent Forms (free)** จาก WordPress.org ก่อนนำเข้าเนื้อหา
2. ไปที่ **Appearance → Themes → Add New → Upload Theme** เลือก `victus-people.zip` แล้วกด **Activate**
3. ไปที่ **Appearance → Starter content** แล้วกด **Import starter content** หรือใช้ `wp victus import` ผ่าน WP-CLI
4. เปิดหน้าแรก หากไซต์มีหน้าแรกเดิมอยู่แล้ว ให้เลือก **Home** ที่สร้างจากชุดตัวอย่างใน **Settings → Reading → A static page**

ตัวนำเข้าจะสร้าง Home, บริการ 5 รายการ, หน้ารวม Case Study, เคส 2 เรื่อง, คำรับรอง 10 รายการ, บทความ, เมนู และรูปใน Media Library เมื่อลงสำเร็จจะบันทึกสถานะไว้ การรันซ้ำจะรักษาข้อความ รูป ลำดับ สถานะ และรายการที่ผู้ดูแลลบไปแล้ว หากการนำเข้าหยุดกลางทาง ให้กดนำเข้าอีกครั้งเพื่อทำต่อ

### การอัปเดตเว็บที่ใช้งานอยู่

Deploy เฉพาะไฟล์ธีมผ่าน Git แก้ข้อความ รูป เมนู จำนวนคนในเคส และรีวิวใน WordPress ของเว็บนั้นโดยตรง การ Deploy ไม่ต้องกด **Import starter content** และไม่ต้องนำฐานข้อมูล Local มาทับ

แก้ตารางเปรียบเทียบ การ์ดสี่สี และข้อความในแผนผังที่ **Services → Insights Discovery® → Model comparison and colour energies** แต่ละสีมีช่องสำหรับรายการคุณลักษณะและคำแนะนำ ให้พิมพ์หนึ่งข้อต่อบรรทัด

## แก้เนื้อหา

เปิด **Theme Settings** ในเมนูซ้ายของ WordPress เพื่อแก้ส่วนที่ใช้ร่วมกันทั้งเว็บ เลือกแท็บ แก้ค่า แล้วกด **Save settings** ใช้ลิงก์ **View site in a new tab** เพื่อตรวจผลหลังบันทึก

| แท็บ | วิธีใช้ |
| --- | --- |
| Header & Button | เลือกโลโก้สีอ่อนสำหรับ Hero และโลโก้สีเข้มสำหรับแถบสีขาว ถ้าเว้นช่องที่สองจะใช้โลโก้ท้ายเว็บ แก้ข้อความปุ่มและปลายทางของปุ่มได้ที่นี่ |
| Social Links | วางลิงก์โปรไฟล์ในแถวของไอคอนที่ต้องการ แล้วเลือกแสดงที่ส่วนหัว ท้ายเว็บ หรือทั้งสองตำแหน่ง ลากแถวเพื่อเรียงลำดับ ถ้าจะเพิ่ม LINE หรือช่องทางอื่น ให้กด **Add channel** เลือก **Other (upload an icon)** แล้วใส่ชื่อและเลือกรูปไอคอน |
| Contact | ใส่อีเมล เบอร์โทร และที่อยู่ อีเมลและเบอร์โทรยังเป็นปลายทางอัตโนมัติของไอคอนเมื่อเว้นลิงก์ของสองแถวนั้นไว้ |
| Footer | เปลี่ยนโลโก้ ข้อความใต้โลโก้ หัวข้อคอลัมน์ เครื่องหมายการชำระเงิน และลิขสิทธิ์ |

| สิ่งที่ต้องการแก้ | ตำแหน่งใน WordPress Admin |
| --- | --- |
| เมนูนำทาง | **Appearance → Menus** เลือกตำแหน่ง Header, Footer — Explore, Footer — Our Service หรือ Footer — Legal |
| ข้อความ Hero คะแนน ภาพพื้นหลัง และปุ่ม | **Pages → Home → Page sections → Hero** |
| ตัวเลข หน่วย ป้ายกำกับ และลำดับโลโก้ลูกค้า | **Pages → Home → Page sections → Numbers & clients** ลากรูปเพื่อเรียงลำดับ |
| ปัญหา ผลลัพธ์ และเนื้อหาแต่ละขั้น | **Pages → Home → Page sections → Team challenges / 90-day outcomes / Process** |
| หัวข้อและคำแนะนำก่อนรายการบริการ | **Pages → Home → Page sections → Services** |
| การ์ดบริการ | **Services** ใช้ Title, Featured image, Short description และปุ่มของแต่ละรายการ |
| กราฟคะแนน ภาพกิจกรรม และคำอธิบายที่มา | **Pages → Home → Page sections → Satisfaction and case studies** ใส่คะแนน 0–100 และเรียงภาพในแกลเลอรี |
| คำรับรองลูกค้า | เพิ่มและแก้คำพูด รูป และโลโก้ใน **Testimonials** เลือกและลากเรียงที่ **Pages → Home → Testimonials → Featured testimonials** |
| Giving Back, FAQ และปุ่มท้ายหน้า | **Pages → Home → Page sections → Giving back / FAQ / Closing CTA** |
| เนื้อหาบทความ หมวดหมู่ วันที่ และรูปปก | **Posts** เลือกและลากเรียงบทความที่จะแสดงใน **Pages → Home → Page sections → Articles** |

สร้างหน้าใหม่จาก **Theme Settings → Navigation & pages → Create page with Page Builder** หรือเปิด **Pages → Add New** แล้วเลือกเทมเพลต **Victus Page Builder** ตั้งชื่อหน้า ตรวจลิงก์ แล้วเลือก **Add section → Page designs** เพื่อเพิ่ม Hero, Client logos, Our process, Services, Testimonials หรือ Latest articles ลงในหน้านี้ ลากแถวหรือใช้ปุ่ม **Move up / Move down** เพื่อจัดลำดับ ดูผลด้วย **Preview page** และเก็บฉบับร่างด้วย **Save Draft** เมื่อพร้อมให้กด **Publish** แล้วเพิ่มหน้าลงเมนูที่ต้องการผ่าน **Appearance → Menus** แยกต่างหาก

หน้าแรก หน้าเมนูหลัก และหน้าบริการใช้ **Page sections** ในตัวแก้ไข เปิด **Add section → Standard layouts** เพื่อเลือก FAQ, ข้อความ, ข้อความคู่รูป, แกลเลอรี หรือปุ่มชวนติดต่อ รูปตัวอย่างแสดงหน้าตาของแต่ละแบบ แต่ละหน้ามีเนื้อหาของตัวเอง

สำหรับหน้าลงทะเบียน เลือก **Add section → Standard layouts → Form** ใส่ **Heading** และ **Subheading** ได้ตามต้องการ แล้วเลือกฟอร์มที่เผยแพร่ใน **Fluent Forms** ใช้ **Manage forms** เพื่อแก้ช่องกรอก อีเมลแจ้งเตือน และข้อความเมื่อส่งสำเร็จ หากต้องการให้ปุ่ม Hero เลื่อนมาที่ฟอร์ม ให้ใส่ `#form` ใน **Button URL** หรือใช้ค่าที่แสดงใต้ฟอร์มแต่ละตัวเมื่อมีหลายฟอร์ม ตรวจลิงก์อีกครั้งหลังสลับลำดับ ฟอร์มดาวน์โหลดไฟล์ใช้กับหน้า Resources เท่านั้น

เปิดส่วนที่ต้องการแล้วคลิกหัวข้อหรือย่อหน้าเพื่อพิมพ์แก้ตรงนั้น ช่องสำหรับปุ่มและการตั้งค่าเพิ่มเติมเปิดได้จากชื่อกลุ่ม ใน **Case Studies** กดแถบ **Progress and next steps** เพื่อแก้หัวข้อและกรอกผลลัพธ์ในตาราง กด **Add a result** ใต้ตารางเพื่อเพิ่มรายการ และ **Preview page** เพื่อดูหน้าเว็บก่อนบันทึก

ตัวอย่างใน **Pages → Contact Us** เลือก **Add section → Standard layouts → Frequently asked questions** กด **Add question** เพื่อใส่คำถามและคำตอบ ลากแถว FAQ ไปไว้เหนือหรือใต้ฟอร์ม ใช้ **Shown / Hidden** เพื่อเลือกว่าจะแสดงหรือเก็บไว้แก้ภายหลัง และกด **Preview page** เพื่อดูผลก่อนเผยแพร่

เมื่อเปิดหน้าแรกเดิม ธีมแสดงเนื้อหาที่มีอยู่เป็น 12 ส่วนตามลำดับเดิม สำหรับหน้าที่ใช้ตัวแก้ไขบล็อกปกติ เช่น หน้านโยบาย ให้เปิด **Meta Boxes → Additional page sections** ใต้ตัวแก้ไขเพื่อเพิ่มส่วนต่อท้ายเนื้อหา

กด **Update** หลังแก้ไข บริการและเคสจะแสดงเมื่อมีสถานะ Published เรียงจากค่าน้อยไปมากตามช่อง **Order** ในตัวแก้ไขรายการ หากค่าเท่ากันจะเรียงตาม ID บริการลำดับแรกใช้การ์ดใหญ่บนเดสก์ท็อป เมื่อต้องการซ่อนรายการ ให้เปลี่ยนเป็น Draft

เมนูย่อย **Our Service** อยู่ใน **Appearance → Menus → Header** รายการเริ่มต้นทั้งห้าลิงก์ไปหน้ารายละเอียดของบริการนั้น ลากเพื่อเรียงรายการหรือแก้ URL ได้ หากต้องการแก้คำอธิบาย เปิด **Screen Options → Description** แล้วแก้ในรายการเมนูนั้น

ช่อง URL ของ CTA เว้นว่างได้ ป้ายจะแสดงตามแบบ เมนูที่ยังรอปลายทางใส่ `#` ในช่อง URL ของ WordPress ได้ ธีมจะแสดงเป็นข้อความ เมื่อมีปลายทางแล้วให้ใส่ URL จริง ลิงก์โทรและอีเมลใช้ค่าจากข้อมูลติดต่อเมื่อช่องปลายทางของไอคอนว่าง

## ไฟล์และการดูแลธีม

- `theme.json` และ `assets/css/site.css` กำหนดสี ความกว้าง ระยะห่าง ตัวอักษร และสถานะปุ่ม
- ใช้คลาส `liquid-glass` กับพื้นผิวกระจก และกำหนดความหนาขอบด้วย `--glass-stroke` ป้ายคะแนนใช้ 0.75px และกรอบผลลัพธ์ใช้ 1.5px ค่าเบลอ สี และจังหวะ hover ของปุ่มอยู่ใน `theme.json → settings.custom`
- `front-page.php` เรียกส่วนต่าง ๆ จาก `template-parts/` ส่วน `header.php` และ `footer.php` ใช้ซ้ำผ่าน WordPress
- `acf-json/` เก็บ ACF Local JSON ธีมโหลดฟิลด์จากโฟลเดอร์นี้ หลังแก้โครงสร้างใน ACF ให้เก็บ JSON รุ่นใหม่พร้อมธีม
- `starter-content/content.json` และ `starter-content/media/` เป็นชุดตัวอย่างสำหรับการติดตั้งใหม่ หลังนำเข้าให้เปลี่ยนภาพผ่าน Media Library หรือช่องภาพในแอดมิน
- ธีมโหลด **Acumin Pro** จากไฟล์ WOFF2 ใน `assets/fonts/` โดยลงทะเบียนน้ำหนัก 300, 400, 500, 600, 700 และ 900 ใน `theme.json` ตัวเนื้อหาใช้น้ำหนัก 400 และ Hero ใช้น้ำหนัก 900
- The service layouts are stored in `inc/service-layouts/`. Their field definitions are included in ACF Local JSON.

## Editing a service

1. Open **Services → Add Service**, give it a title and choose **Start with a service design**. Select one of the five designs and click **Save Draft** to load its sections, or choose **Build my own sections** and click **Add section**.
2. Under **Page sections**, open **Page hero** to edit the headline, introduction, photo and button. It stays at the top. Click **Shown** or **Hidden** to change its visibility while keeping the content.
3. Expand any row below the hero to edit it. Use the Media Library to replace photos, drag gallery images to change their order, and use **Add question**, **Add masterclass**, or the relevant item button to extend a list.
   Gallery thumbnails open the full Media Library image. Set its **Alt Text** and optional **Caption** in Media.
   Drag these sections by their headers to reorder them. Use **Shown** or **Hidden** to change visibility. The duplicate and delete controls act on that section. Click **Save Draft** or **Update**, then **Preview** or **View Service**.
4. The separate **Homepage card** tab controls the teaser and button on Home. Use **Featured image** for the card photo and **Order** for its position on Home.
5. To feature a new published service in a menu, open **Appearance → Menus**, add it under **Our Service** in Header or add it to **Footer — Our Service**, then save the menu.

Each question list opens one answer at a time. Select the open question again to close it. On ordinary WordPress pages, consecutive Details blocks form a group. You can also assign a group name in the block settings.

The Teams and Leadership module layouts keep the introduction below the header while readers scroll through the cards on desktop. On smaller screens, the introduction sits above the cards. Adding these layouts to another service carries the same behavior with them. The entrance and accordion timings are shared in `theme.json`. Visitors who prefer reduced motion see the content immediately.

Resource tile and podcast/chat URLs come from **Theme Settings → Service resources**. The email destination comes from **Theme Settings → Contact**. An individual video's destination can be set in its section. Leave an optional URL empty to display the original artwork or label.

On a site running version 2.0, run **Appearance → Starter content → Import starter content** once to migrate the five existing services. The importer reads the saved page bodies and keeps the originals in WordPress. Later imports preserve section order, edits, disabled sections and intentional removals.

## Managing case studies

- In **Testimonials**, enter the client name as the title. The **Testimonial card** fields control the quotation, name override, job title, portrait and company logo. Select and drag published cards in **Featured testimonials** on Home or i2i Event.
- Under **Home → Satisfaction and case studies**, choose the cases to feature below the score or turn the case carousel off.
- Open **Case Studies → Add Case Study**. Enter the case title and fill out **Directory card**. The featured metric is optional. Published cases appear in the directory automatically.
- Each detail page uses the same sequence. Open the numbered section you want to edit, such as **Headline results**, **Findings and colour wheel** or **Progress and next steps**. Click **Shown** or **Hidden** on its header to change its visibility. Add individual steps, survey measures or quotes inside the relevant section.
- Under **Findings and colour wheel**, enter the number of people for each colour. The wheel calculates the total and the four percentages. A zero is valid. Leave all four blank to hide the wheel.
- In **Survey gauges and participant quotes**, each response has a count, a total and its survey statement. The semicircle fills to the response ratio when it enters the viewport. The closing **Talk to Us** invitation and its two recommendation scores appear automatically on every case detail.
- Open **Pages → Case Study → Case study directory** to edit or reorder the hero, case directory and closing invitation. In **Show these cases first**, drag selected cases into their preferred order. Remaining published cases follow their **Order** setting.
- Edit the program duration in the card context. Use the closing invitation fields on each case to set the heading, metrics and link. A blank heading keeps the original invitation.


## About and Blog

- **Pages → About Us → About page** contains the hero, founders’ story, communication values, advantages, quotation and certifications. Choose **Add section** to insert a layout. Drag its handle to reorder it or use the row menu to disable it. Re-enable it to restore the saved content.
- **Pages → Blog → Blog directory** controls the banner and article listing. Select filter categories, set the number of articles to show per page and drag featured articles into display order. Other published posts follow by publication date.
- **Posts → Add New** opens the normal WordPress block editor. Use Heading 2 blocks to populate the table of contents. Set the featured image, categories and tags in the post sidebar. An optional wide cover can be chosen independently of the card thumbnail.
- Use **Posts → Guest authors** to manage an external contributor’s biography and portrait. Select the contributor in the post sidebar, or use the post’s WordPress author.
- The About quote’s **Schedule a call** button opens the Victus People scheduling page. Change its destination in the quotation section.

## Free Resources

- In **Free Resources → Add resource**, enter the title and summary, choose a category and cover, then select a document under **Download file**. For a web tool, use **External tool URL**. A selected file takes priority. Visitors enter their email before the site opens the resource. Enable **Show email field in featured banner** for an inline form. Use **Display order** to put lower numbers first within a category.
- Use **Free Resources → Resource categories** to rename or add categories. Categories appear in the library once they contain a published resource. Use **Featured placement only** for resources intended solely for banners.
- In **Pages → Free Resources → Page sections**, choose **Add section** for a hero, introduction, featured resource or library. Drag a row to reorder it. Use its three-dot menu to disable or enable it. Featured sections use the selected resource’s cover, summary and button.
- In the library section, choose which categories come first and which one opens initially. Newly populated categories are included automatically.
- The English starter library includes 46 WordPress posts and 17 resource PDFs. The survey banner and resource cards open their respective Media Library files after the request is saved.
- In **Free Resources → Download requests**, administrators can search by email, filter by resource or export the filtered results as CSV. Each successful handoff records the email, resource and time. Dates in the dashboard follow the site timezone. CSV dates are in UTC.
- The form records resource requests only. It does not subscribe the visitor to email marketing or send a message. WordPress **Tools → Export Personal Data / Erase Personal Data** includes the request history.

## i2i Live Event and Contact Us

- Open **Pages → i2i Live Event** or **Pages → Contact Us** and edit **Page sections**. Use **Add section** to insert a layout, drag its handle to move it, or use its three-dot menu to disable and enable it. Click **Update** to publish.
- On the event page, edit the date and venue, poster images and video destinations, workshop gallery, client score, selected testimonials, reasons to attend, FAQs and closing invitation. The video layout supports on-page YouTube playback and externally hosted keynotes. The closing button defaults to Contact Us.
- On Contact Us, edit the introduction, section headings and privacy link. Select the form in the Contact form section. Published **Services** supply the choices in the default contact form. The sidebar reads the address, phone, email and social links from **Theme Settings**.

## Website forms

- Go to **Fluent Forms → Forms**, open a form and select **Edit** to change fields, labels, required questions and the submit button. Use **Settings & Integrations** for the confirmation message and email notifications. **Entries** shows responses for that form.
- **Contact Us** starts with a notification to the address configured during the starter import. Check the recipient in **Email Notifications** before launch. Maintain the service dropdown directly in Fluent Forms. Saving a service leaves the form untouched.
- **Free Resource Request** powers the featured banner, library dialog and individual request page. Keep the input names `resource_email`, `resource_id` and `resource_title`. Choose the destination in the resource editor. **Free Resources → Download requests** lists which materials an email requested and provides CSV export.
- **Privacy Policy** and **Terms of Use** use the WordPress block editor. The English starter policies describe the local site and need owner review before publication on the public site.

## Search and migration

With the free **Yoast SEO** plugin active, the starter import seeds English titles and descriptions in each existing page, article, service and case study. Editors can change them under **Yoast SEO → Search appearance** in the editor. Category and tag archives use templates in Yoast's settings.

Move the WordPress database, uploads, theme and plugins together. Use a WordPress-aware domain replacement, refresh permalinks and rebuild Yoast's SEO data on the destination. The theme preserves the former English author and blog routes and the original service overview at `/training/`. Older resource PDF addresses resolve to their matching email request forms. If an old PDF still exists at its public path, configure that redirect at the web server or CDN before static files are served.

Open `/sitemap_index.xml` and check representative landing pages, canonical URLs, images and redirects on the live domain before submitting the sitemap to Search Console. WordPress page responses on a `.local` installation carry a hostname-specific `X-Robots-Tag: noindex` header.
