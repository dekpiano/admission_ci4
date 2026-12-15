# Minimal Admission Homepage Implementation Plan

> **For agentic workers:** Implement inline in the current workspace. Keep this change scoped to the public admission homepage.

**Goal:** Make it easy for students to find and start the correct application flow, especially on mobile.

**Architecture:** Rework only the presentation in `app/Views/User/UserHome.php`; keep the existing PHP data, `openRegisterPDPA()` flow, and route behavior. Preserve the current bottom navigation and offcanvas drawer in `app/Views/User/UserLayout.php` unchanged.

**Tech Stack:** CodeIgniter 4 PHP view, Bootstrap grid, existing CSS, SweetAlert2.

**Spec:** Approved in chat: compact enrollment status, grade selection as the primary action, a full-bleed mobile hero that fills the screen above the fixed bottom navigation, secondary services below, details lower on page, no invented dates, preserve school colors and existing navigation.

## Global Constraints

- Suankularb pink `#ff6b8b`, sky blue `#56ccf2`, existing gradient.
- Mobile-first, centered content, Thai language, Buddhist Era dates.
- Do not remove or overwrite the bottom navigation or `#mobileOffcanvasDrawer`.
- Keep SweetAlert2 for dialogs and retain the existing PDPA flow.
- Do not invent schedule dates or alter admission/system data.

## Review Focus

- At 320–430px, no horizontal overflow; grade choices remain readable and tappable.
- On smartphones, the hero spans edge-to-edge and fills the viewport area above the 68px bottom navigation.
- At tablet and desktop sizes, keep a clear enrollment-first hierarchy.
- Support any configured set of open grades, including one grade, six grades, or no grades.
- Keep school status and countdown truthful; only show countdown when configured.
- Avoid duplicating the primary application action in the services section.

### Task 1: Simplify the admission homepage

**Files:**
- Modify: `app/Views/User/UserHome.php`
- Preserve: `app/Views/User/UserLayout.php`

- [x] Compact the hero and make configured grade buttons the primary CTA.
- [x] Remove the duplicate apply card while retaining status, reporting, announcements, and statistics links as secondary services.
- [x] Keep course/quota, schedule, and application guidance below the primary actions; do not invent schedule data.
- [x] Manually verify at mobile, tablet, and desktop widths; confirm no horizontal overflow and that grade buttons still invoke the existing PDPA registration flow.
