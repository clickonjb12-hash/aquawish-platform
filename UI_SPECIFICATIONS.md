# AQUAWISH PLATFORM - UI/UX SPECIFICATIONS

## DESIGN SYSTEM

### Color Palette

```
Primary Brand Colors:
├─ Primary Blue: #2563eb
├─ Primary Dark: #1e40af
├─ Accent Teal: #14b8a6
├─ Success Green: #10b981
├─ Warning Orange: #f59e0b
├─ Error Red: #ef4444
└─ Neutral Gray: #6b7280

Grayscale:
├─ White: #ffffff
├─ Light Gray: #f3f4f6
├─ Medium Gray: #9ca3af
├─ Dark Gray: #374151
└─ Black: #000000

Semantic Colors:
├─ Info Blue: #3b82f6
├─ Success Green: #10b981
├─ Warning Orange: #f59e0b
├─ Error Red: #dc2626
└─ Status Gray: #6b7280
```

### Typography

```
Font Stack: 'Inter', 'Segoe UI', sans-serif

Heading Hierarchy:
├─ H1: 36px, Bold (700), Primary dark
├─ H2: 28px, Bold (700)
├─ H3: 24px, Bold (700)
├─ H4: 20px, Semibold (600)
├─ H5: 16px, Semibold (600)
└─ H6: 14px, Medium (500)

Body Text:
├─ Body Large: 16px, Regular (400), line-height 1.5
├─ Body Regular: 14px, Regular (400), line-height 1.6
├─ Body Small: 12px, Regular (400), line-height 1.5
└─ Caption: 11px, Medium (500), Gray

Links:
├─ Color: Primary Blue (#2563eb)
├─ Hover: Primary Dark (#1e40af)
├─ Underline: On hover
└─ Focus: Outline 2px solid
```

### Spacing Scale

```
2px  → xs
4px  → sm
8px  → base
12px → md
16px → lg
24px → xl
32px → 2xl
48px → 3xl
64px → 4xl
```

### Border Radius

```
Buttons: 6px
Cards: 8px
Modals: 12px
Input Fields: 6px
Large Sections: 12px
```

### Shadows

```
xs: 0 1px 2px rgba(0,0,0,0.05)
sm: 0 1px 3px rgba(0,0,0,0.1)
md: 0 4px 6px rgba(0,0,0,0.1)
lg: 0 10px 15px rgba(0,0,0,0.1)
xl: 0 20px 25px rgba(0,0,0,0.1)
```

---

## CUSTOMER INTERFACE WIREFRAMES

### 1. HOMEPAGE

```
┌─────────────────────────────────────────────────┐
│         Header with Navigation                  │
├─────────────────────────────────────────────────┤
│                                                 │
│    ┌───────────────────────────────────────┐  │
│    │     HERO SECTION                      │  │
│    │  "Custom Water Bottles for Your Event"│  │
│    │                                       │  │
│    │     [Start Designing]  [See Templates]│  │
│    └───────────────────────────────────────┘  │
│                                                 │
│    ┌───────────────────────────────────────┐  │
│    │  FEATURED TEMPLATES CAROUSEL           │  │
│    │  [Wedding] [Walima] [Birthday] [etc]  │  │
│    │  Scroll → View more                   │  │
│    └───────────────────────────────────────┘  │
│                                                 │
│    ┌───────────────────────────────────────┐  │
│    │  WHY CHOOSE AQUAWISH                  │  │
│    │  ├─ Professional Designs              │  │
│    │  ├─ Fast Turnaround                   │  │
│    │  ├─ Affordable Pricing                │  │
│    │  └─ Quality Guaranteed                │  │
│    └───────────────────────────────────────┘  │
│                                                 │
│    ┌───────────────────────────────────────┐  │
│    │  CUSTOMER TESTIMONIALS                │  │
│    │  [Testimonial 1] [Testimonial 2] ...  │  │
│    └───────────────────────────────────────┘  │
│                                                 │
│    ┌───────────────────────────────────────┐  │
│    │  CTA SECTION                          │  │
│    │  "Ready to Order?"                    │  │
│    │     [Login]  [Register]               │  │
│    └───────────────────────────────────────┘  │
│                                                 │
├─────────────────────────────────────────────────┤
│         Footer with Contact Info                │
└─────────────────────────────────────────────────┘
```

### 2. LABEL DESIGNER INTERFACE

```
┌─────────────────────────────────────────────────────────┐
│  Header: AquaWish | Designer | [Save Draft] [Submit]   │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  ┌────────────┬─────────────────────┬──────────────┐  │
│  │   TOOLBAR  │                     │   PREVIEW    │  │
│  │            │    CANVAS AREA      │   PANEL      │  │
│  │ • Template │                     │              │  │
│  │ • Upload   │  ┌───────────────┐  │  Bottle Size │  │
│  │ • Text     │  │   FABRIC.JS   │  │  250/500/1k  │  │
│  │ • Image    │  │   CANVAS      │  │              │  │
│  │ • Shapes   │  │               │  │  [Preview]   │  │
│  │ • Colors   │  │   Editable    │  │              │  │
│  │ • Fonts    │  │   Objects     │  │              │  │
│  │ • Layers   │  │               │  │  Dimensions  │  │
│  │            │  │               │  │  Scale: 1:1  │  │
│  │ • Undo/Redo│  └───────────────┘  │              │  │
│  │ • Clear    │                     │  [Rotate]    │  │
│  │            │                     │  [Resize]    │  │
│  │            │                     │              │  │
│  │            │    ┌────────────┐   │              │  │
│  │  [Save]    │    │  Bottle    │   │  [Download   │  │
│  │  [Export]  │    │ Preview    │   │   PNG]       │  │
│  │  [History] │    │            │   │              │  │
│  │            │    └────────────┘   │              │  │
│  └────────────┴─────────────────────┴──────────────┘  │
│                                                         │
│  ┌───────────────────────────────────────────────────┐ │
│  │  PROPERTIES PANEL (Selected Object)               │ │
│  │  ├─ Font: [Dropdown]    ├─ Size: [Input]         │ │
│  │  ├─ Color: [Picker]     ├─ Opacity: [Slider]     │ │
│  │  ├─ Align: [L/C/R]      ├─ Line Height: [Input]  │ │
│  │  ├─ Bold [✓]  Italic [_]  Underline [U]          │ │
│  │  ├─ Layer: [Dropdown]   ├─ Z-Index: [Buttons]    │ │
│  │  └─ Position X: Y:      ├─ Width: Height:        │ │
│  └───────────────────────────────────────────────────┘ │
│                                                         │
├─────────────────────────────────────────────────────────┤
│  Status: Auto-saving... | Saved at 10:30 AM            │
└─────────────────────────────────────────────────────────┘
```

### 3. ORDER FORM

```
┌──────────────────────────────────────────────────┐
│  Order Form - Step 1 of 3                        │
├──────────────────────────────────────────────────┤
│                                                  │
│  CUSTOMER INFORMATION                           │
│  ┌────────────────────────────────────────────┐ │
│  │ Full Name *                                │ │
│  │ [________________________]                 │ │
│  │                                            │ │
│  │ Email *                                    │ │
│  │ [________________________]                 │ │
│  │                                            │ │
│  │ Phone Number                               │ │
│  │ [________________________]                 │ │
│  │                                            │ │
│  │ WhatsApp Number * ✓                        │ │
│  │ [________________________]                 │ │
│  │  (We'll use this for communication)        │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│  EVENT INFORMATION                             │
│  ┌────────────────────────────────────────────┐ │
│  │ Event Type * [Dropdown ▼]                  │ │
│  │ Wedding / Walima / Holud / Birthday / ... │ │
│  │                                            │ │
│  │ Event Date *                               │ │
│  │ [________________________] (DD-MM-YYYY)    │ │
│  │                                            │ │
│  │ Delivery Date *                            │ │
│  │ [________________________] (DD-MM-YYYY)    │ │
│  │                                            │ │
│  │ Event Location *                           │ │
│  │ [________________________]                 │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│  BOTTLE DETAILS                                │
│  ┌────────────────────────────────────────────┐ │
│  │ Bottle Size *                              │ │
│  │ ○ 250ml    ○ 500ml    ○ 1000ml             │ │
│  │                                            │ │
│  │ Quantity * [_________]                     │ │
│  │                                            │ │
│  │ Estimated Price: Tk. 0                     │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│  [← Previous] [Next →] [Save as Draft]          │
│                                                  │
└──────────────────────────────────────────────────┘
```

### 4. CUSTOMER DASHBOARD

```
┌──────────────────────────────────────────────────┐
│  Welcome, John! | [Account] [Logout]             │
├──────────────────────────────────────────────────┤
│                                                  │
│  QUICK STATS (Cards)                           │
│  ┌──────────────┬──────────────┬─────────────┐ │
│  │ Total Orders │ Pending      │  Completed  │ │
│  │     5        │      1       │      4      │ │
│  └──────────────┴──────────────┴─────────────┘ │
│                                                  │
│  ┌──────────────────────────────────────────┐  │
│  │ [NEW ORDER]  [MY DRAFTS]  [FAVORITES]    │  │
│  └──────────────────────────────────────────┘  │
│                                                  │
│  RECENT ORDERS                                 │
│  ┌──────────────────────────────────────────┐  │
│  │ Order #100234 - Wedding                  │  │
│  │ Status: ◐ Designing                      │  │
│  │ Delivery: June 25, 2026                  │  │
│  │ [View Details] [Download Files]          │  │
│  └──────────────────────────────────────────┘  │
│                                                  │
│  ┌──────────────────────────────────────────┐  │
│  │ Order #100235 - Birthday                 │  │
│  │ Status: ✓ Completed                      │  │
│  │ Delivered: June 10, 2026                 │  │
│  │ [View Details] [Reorder]                 │  │
│  └──────────────────────────────────────────┘  │
│                                                  │
│  SAVED DRAFTS                                  │
│  ┌──────────────────────────────────────────┐  │
│  │ Draft: Wedding Design (May 30)           │  │
│  │ Template: Elegant Wedding                │  │
│  │ [Continue Editing] [Delete]              │  │
│  └──────────────────────────────────────────┘  │
│                                                  │
│  NOTIFICATIONS                                 │
│  ┌──────────────────────────────────────────┐  │
│  │ 🎉 Design Ready for Order #100234        │  │
│  │ 📧 Download your final design files      │  │
│  │ ⏰ [2 hours ago]                         │  │
│  └──────────────────────────────────────────┘  │
│                                                  │
└──────────────────────────────────────────────────┘
```

---

## ADMIN INTERFACE WIREFRAMES

### 1. ADMIN DASHBOARD

```
┌─────────────────────────────────────────────────┐
│ AquaWish Admin | [Calendar] [Settings] [Logout] │
├─────────────────────────────────────────────────┤
│                                                 │
│ DASHBOARD OVERVIEW                             │
│ ┌─────────────┬─────────────┬─────────────┐   │
│ │ Total       │ This Month  │ Pending     │   │
│ │ Orders      │ Revenue     │ Orders      │   │
│ │    156      │  Tk. 85,400 │     12      │   │
│ └─────────────┴─────────────┴─────────────┘   │
│                                                 │
│ ┌─────────────────────────────────────────┐   │
│ │ Completed   │ Designing   │ Delivered   │   │
│ │ Orders      │ Orders      │ Orders      │   │
│ │    120      │     18      │    112      │   │
│ └─────────────────────────────────────────┘   │
│                                                 │
│ CHARTS                                         │
│ ┌────────────────────────────────────────┐    │
│ │ Monthly Orders Chart                   │    │
│ │  ┌─────────────────────────────────┐  │    │
│ │  │                              ╱    │    │
│ │  │                          ╱        │    │
│ │  │                      ╱            │    │
│ │  │                  ╱                │    │
│ │  │              ╱                    │    │
│ │  │          ╱                        │    │
│ │  └─────────────────────────────────┘  │    │
│ │   Jan Feb Mar Apr May Jun             │    │
│ └────────────────────────────────────────┘    │
│                                                 │
│ RECENT ORDERS                                  │
│ ┌────────────────────────────────────────┐    │
│ │ #100240 | John Doe | Wedding         │    │
│ │ Status: Awaiting Customer Approval    │    │
│ │ Designer: Ahmed | [Assign] [Status]   │    │
│ └────────────────────────────────────────┘    │
│                                                 │
│ ┌────────────────────────────────────────┐    │
│ │ #100239 | Jane Smith | Birthday      │    │
│ │ Status: Designing                     │    │
│ │ Designer: Fatima | [View] [Upload]    │    │
│ └────────────────────────────────────────┘    │
│                                                 │
└─────────────────────────────────────────────────┘
```

### 2. ORDER MANAGEMENT

```
┌─────────────────────────────────────────────────┐
│ Orders | [Filters ▼] [Export] [New Order]       │
├─────────────────────────────────────────────────┤
│                                                 │
│ Search: [_________________] | Status: [All ▼]  │
│                                                 │
│ TABLE VIEW                                     │
│ ┌──────┬──────────┬──────────┬─────────────┐  │
│ │ #    │ Customer │ Status   │ Designer    │  │
│ ├──────┼──────────┼──────────┼─────────────┤  │
│ │100240│ John Doe │ Awaiting │ Unassigned  │  │
│ │      │          │ Approval │ [Assign ▼]  │  │
│ │      │          │          │             │  │
│ │ [View Details] [Upload File] [Delete]    │  │
│ ├──────┼──────────┼──────────┼─────────────┤  │
│ │100239│ Jane S.  │ Designing│ Ahmed Khan  │  │
│ │      │          │          │ [Change]    │  │
│ │      │          │          │             │  │
│ │ [View Details] [Status ▼] [Notes]       │  │
│ ├──────┼──────────┼──────────┼─────────────┤  │
│ │100238│ Ali H.   │ Printing │ Fatima      │  │
│ │      │          │          │ [Change]    │  │
│ │      │          │          │             │  │
│ │ [View Details] [Status ▼] [Track]       │  │
│ └──────┴──────────┴──────────┴─────────────┘  │
│                                                 │
│ Pagination: [← Previous] 1 2 3 4 [Next →]     │
│                                                 │
└─────────────────────────────────────────────────┘
```

### 3. TEMPLATE MANAGEMENT

```
┌────────────────────────────────────────────┐
│ Templates | Category: [All ▼] | [Add New]  │
├────────────────────────────────────────────┤
│                                            │
│ GRID VIEW                                 │
│                                            │
│ ┌──────────┐ ┌──────────┐ ┌──────────┐   │
│ │ WEDDING  │ │ WALIMA   │ │ HOLUD    │   │
│ │          │ │          │ │          │   │
│ │ [Image]  │ │ [Image]  │ │ [Image]  │   │
│ │          │ │          │ │          │   │
│ │ Used: 24 │ │ Used: 18 │ │ Used: 12 │   │
│ │ [Edit]   │ │ [Edit]   │ │ [Edit]   │   │
│ │[Delete]  │ │[Delete]  │ │[Delete]  │   │
│ └──────────┘ └──────────┘ └──────────┘   │
│                                            │
│ ┌──────────┐ ┌──────────┐ ┌──────────┐   │
│ │ BIRTHDAY │ │CORPORATE │ │  MILAD   │   │
│ │          │ │          │ │          │   │
│ │ [Image]  │ │ [Image]  │ │ [Image]  │   │
│ │          │ │          │ │          │   │
│ │ Used: 31 │ │ Used: 15 │ │ Used: 8  │   │
│ │ [Edit]   │ │ [Edit]   │ │ [Edit]   │   │
│ │[Delete]  │ │[Delete]  │ │[Delete]  │   │
│ └──────────┘ └──────────┘ └──────────┘   │
│                                            │
│ [Load More Templates...]                  │
│                                            │
└────────────────────────────────────────────┘
```

### 4. CMS PAGE EDITOR

```
┌────────────────────────────────────────────────┐
│ Edit Page: Homepage | [Preview] [Publish]      │
├────────────────────────────────────────────────┤
│                                                │
│ SEO SETTINGS                                  │
│ ┌──────────────────────────────────────────┐ │
│ │ Meta Title:                              │ │
│ │ [_____________________________________]  │ │
│ │                                          │ │
│ │ Meta Description:                        │ │
│ │ [_____________________________________]  │ │
│ │ Character count: 152/160                 │ │
│ └──────────────────────────────────────────┘ │
│                                                │
│ PAGE SECTIONS                                 │
│ ┌──────────────────────────────────────────┐ │
│ │ ▼ Hero Section                    [Edit] │ │
│ │ ▼ Features Section                [Edit] │ │
│ │ ▼ Testimonials Section            [Edit] │ │
│ │ ▼ CTA Section                     [Edit] │ │
│ │ + Add Section [Insert ▼]                 │ │
│ └──────────────────────────────────────────┘ │
│                                                │
│ SECTION EDITOR (Hero Section)                 │
│ ┌──────────────────────────────────────────┐ │
│ │ Title:                                   │ │
│ │ [_____________________________________]  │ │
│ │                                          │ │
│ │ Description:                             │ │
│ │ ┌──────────────────────────────────────┐ │ │
│ │ │ Rich Text Editor                      │ │ │
│ │ │                                       │ │ │
│ │ │ [B] [I] [U] [Link] [Image] [Video]   │ │ │
│ │ │ _____________________________________ │ │ │
│ │ │                                       │ │ │
│ │ └──────────────────────────────────────┘ │ │
│ │                                          │ │
│ │ Background Image:                        │ │
│ │ [Choose File] or [Upload] [Remove]       │ │
│ │                                          │ │
│ │ Button Text: [__________]                │ │
│ │ Button Link: [__________]                │ │
│ └──────────────────────────────────────────┘ │
│                                                │
│ [Cancel] [Save Draft] [Publish]              │
│                                                │
└────────────────────────────────────────────────┘
```

---

## RESPONSIVE DESIGN BREAKPOINTS

```
Mobile First Approach:

xs: 320px  (Mobile - Small phones)
sm: 640px  (Mobile - Large phones)
md: 768px  (Tablet - Portrait)
lg: 1024px (Tablet - Landscape)
xl: 1280px (Desktop)
2xl: 1536px (Large Desktop)

Key Changes:
• xs: Single column, large buttons
• sm: Single column, optimized spacing
• md: Two columns where appropriate
• lg: Three+ columns for dashboards
• xl: Full layout with sidebars
• 2xl: Wide layouts, multi-column
```

---

## INTERACTION PATTERNS

### Loading States

```
• Spinner: Rotating circular icon
• Skeleton: Gray placeholder boxes
• Progress bar: Long operations
• Toast: Quick feedback messages
```

### Success/Error Messages

```
Success Toast (Top-right):
┌─────────────────────────────────┐
│ ✓ Order saved successfully!     │
│ Auto-close in 5 seconds         │
└─────────────────────────────────┘

Error Banner (Top):
┌─────────────────────────────────┐
│ ✗ Please fill all required fields│
│ [Dismiss]                       │
└─────────────────────────────────┘

Modal Confirmation:
┌─────────────────────────────────┐
│ Delete Order #100234?           │
│                                 │
│ This action cannot be undone.   │
│                                 │
│ [Cancel] [Delete]               │
└─────────────────────────────────┘
```

### Form Validation

```
Real-time validation:
• Email format check (icon feedback)
• Phone number validation
• Required field indicators (*)
• Character count (for descriptions)
• Minimum length requirements
• Visual error states

On Submit:
• Scroll to first error
• Highlight all invalid fields
• Show error message
• Focus first error field
```

### Navigation Patterns

```
Customer Site:
• Top navigation bar
• Sticky header on scroll
• Mobile hamburger menu
• Breadcrumb navigation
• Footer navigation

Admin Site:
• Sidebar navigation (collapsible on mobile)
• Top action bar
• Breadcrumb trail
• Quick search
• User menu (top right)
```

---

## ACCESSIBILITY STANDARDS

```
WCAG 2.1 Level AA Compliance:

• Semantic HTML (header, nav, main, footer)
• Proper heading hierarchy (h1 → h6)
• Alt text for all images
• ARIA labels for form inputs
• Color contrast ratio 4.5:1 (normal), 3:1 (large)
• Keyboard navigation support
• Focus indicators visible
• Form labels associated with inputs
• Error messages linked to inputs
• Skip navigation links
• Testing with screen readers
• RTL support for Bangla
```

---

## MOBILE FIRST CONSIDERATIONS

```
Touch Targets:
• Minimum 44px × 44px for buttons
• Adequate spacing between touch elements
• No hover-only interactions

Mobile Navigation:
• Hamburger menu
• Bottom navigation for primary actions
• Sticky header with main actions
• Searchable menus

Mobile Forms:
• Large input fields (44px minimum)
• Single column layouts
• Clear error messages
• Save progress automatically
• Mobile-friendly file uploads

Performance:
• Lazy load images
• Minimize animations
• Reduce redirects
• Optimize for slow networks
• WebP image format
• Efficient JavaScript loading
```

---

**All UI components use Tailwind CSS utilities for consistency and maintainability.**
