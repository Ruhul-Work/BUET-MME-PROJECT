# Website Content Management Guide

This document specifies which sections of the MME-BUET website are dynamically managed through the Admin Panel and which are statically hardcoded in the source code.

## 1. Dynamic Content (Managed from Admin Panel)
The following content is fully dynamic. You can add, edit, or delete these items directly from the backend dashboard without any code changes.

- **People / Faculty:**
  - **Faculty Members:** Name, Image, Designation, Education, Biography, Social Links, Research Interests.
  - **Faculty Status:** "On Leave" status and custom "Sort Order" for displaying on the frontend.
  - **Staff & Support Officers:** Details, roles, and images of the support team.
  - **Faculty Designations:** Creating and managing different designations.
- **Academics & Courses:**
  - **Courses:** Course titles, credits, and descriptions.
  - **Academic Categories:** Programs and related sub-categories.
- **Notices & News/Events:**
  - **Notice Board:** Adding and categorizing notices.
  - **News & Events:** Posting latest news and upcoming events.
- **Research & Labs:**
  - **Research Projects:** Research details, publications, and specific research pages.
  - **Labs:** Information about department laboratories.
  - **Industry Services:** Details about services provided to industries.
- **Media & Resources:**
  - **Gallery:** Image and service galleries.
  - **Downloads:** Manageable files and download categories.
  - **Banners:** Slider/banner management for the frontend.
- **Others:**
  - **Contact Messages:** Contact form submissions.
  - **System Settings:** Basic site settings (if configured).
  - **Users & Roles:** Admin user management, permissions, and firewall rules.

## 2. Static Content (Hardcoded in Source Code)
The following content is structurally fixed or contains hardcoded text. Changing these requires modifying the actual `Blade` (HTML) template files in the source code.

- **Website Layouts (Header/Footer):**
  - The main navigation menu structure (the dropdowns and links).
  - Footer copyright text, quick links, and static university information.
- **Home Page Static Blocks:**
  - Welcome headings, "About the Department" static introductions (unless tied to a specific settings field).
  - Specific call-to-action sections like "Need Help? We Are Here To Help You".
- **Specific Business Logic Strings:**
  - The "Head of the Department" role detection logic. (The system identifies the HOD by explicitly checking for the exact string `"Head of the Department"` in the database/controller).
- **Page Titles & Breadcrumbs:**
  - The page title headers (e.g., "Faculty Directory" banner) and breadcrumb shapes.

## 3. How to Update Static Values
If a developer needs to update the static strings, they can locate them in the following directories:

- **Frontend Views (General pages, Home, Headers, Footers):** 
  Path: `core/resources/views/frontend/`
- **Header & Footer specific files:** 
  Path: `core/resources/views/frontend/layouts/`
- **Specific Module Pages (e.g., Faculty, Academics):** 
  Path: `core/resources/views/frontend/modules/`

---
## 4. already dynamicaly upload data
- Faculty photos and data is already dynamicaly uploaded from the admin panel.


---

*Note for Client/Admin: If you find that a static section needs to be updated frequently, please contact the development team (Bintel Future Tech Support Team) so they can convert it into a dynamic module managed from your Admin Panel.*
