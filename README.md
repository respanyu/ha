# Habereta.com - Kirby CMS Implementation

This is a Kirby CMS implementation of habereta.com with comprehensive content management and search capabilities.

## Project Structure

### Templates (`site/templates/`)
- **`home.php`** - Homepage template displaying featured content and site navigation
- **`category.php`** - Category/sub-category template for browsing content
  - URL structure: `/category/sub-category` (e.g., `/visa-information/immigration`)
- **`blog-post.php`** - Individual blog post template
  - Displays title, category, date, and full content
  - Includes social share buttons (WhatsApp, Telegram, Facebook, Twitter)
  - Shows breadcrumb navigation to parent category
- **`search.php`** - Search results template
  - Searches blog post titles, descriptions, excerpts, and content
  - Matches category and subcategory titles and slugs
  - Displays results sorted by date (most recent first)
- **`login.php`** - User login page
- **`register.php`** - User account registration page
- **`error.php`** - Error page template
- **`default.php`** - Default template for generic pages

### Snippets (`site/snippets/`)
- **`header.php`** - Site header with dynamic navigation and dropdown sub-menus
- **`footer.php`** - Footer with links and metadata
- **`hero.php`** - Hero section with search form and featured info
- **`weather.php`** - Weather widget (currently static)

### Blueprints (`site/blueprints/pages/`)
- **`blog-post.yml`** - Blueprint for blog posts with fields: title, category, date, excerpt, content, description
- **`category.yml`** - Blueprint for categories and sub-categories
- **`default.yml`** - Default blueprint for other page types

### Configuration (`site/config/`)
- **`routes.php`** - Custom routes for search, login, and register pages
- **`config.php`** - Site hooks for automatic page management and status handling

### Assets (`assets/`)
- **`js/script.js`** - Mobile menu toggle and search functionality
- CSS files are served from external CDN (habereta.com)

## Features

### Search Functionality ✅
- Integrated search form in hero section
- Manual search matcher that queries across:
  - Blog post title, description, excerpt, and content
  - Parent and selected category titles and slugs
- Results displayed with excerpts and metadata
- Sorted by date (most recent first)

### Content Management ✅
- Hierarchical category structure (categories and sub-categories)
- Blog posts automatically organized under selected category
- Status management (drafted/listed pages)
- Metadata fields for SEO (descriptions, excerpts)

### User Authentication ✅
- Login page at `/login`
- Registration page at `/register`
- User account management via routes

### Navigation ✅
- Main navigation with dropdown menus for sub-categories
- Mobile-responsive menu toggle
- Breadcrumb navigation on individual posts
- Category browsing at `/:category` and `/:category/:subcategory`

## Content Structure

### Example Content Layout
```
content/
├── home/
│   └── home.txt
├── 1_visa-information/               (Category)
│   ├── category.txt
│   ├── 1_immigration-post/           (Sub-category)
│   │   ├── category.txt
│   │   └── blog-post.txt
│   ├── 2_passport-info/              (Sub-category)
│   │   └── category.txt
│   └── 4_immigration/
│       ├── category.txt
│       └── 1_passport-announcement/  (Blog post)
│           └── blog-post.txt
├── 2_tourism/                        (Category)
│   ├── category.txt
│   └── [blog posts and sub-categories]
└── [other categories...]
```

### Creating Content

#### Blog Post Format
```txt
Title: Immigration Post Title

----

Category: - page://[uuid-of-selected-category]

----

Date: 2026-01-21

----

Excerpt: Short description shown in listings

----

Text: Full blog post content here

----

Description: Meta description for SEO
```

#### Category Format
```txt
Title: Category Name

----

Text: Optional category description

----

Description: Meta description for SEO
```

## Usage Instructions

1. **Create Categories**: Use Kirby Panel to create category pages with the `category` template
2. **Create Blog Posts**: Add blog posts under categories using the `blog-post` template
   - Select the parent category in the category field
   - Add date, excerpt, and content
3. **Access Search**: Navigate to `/search` or use the search form in the hero section
4. **Browse by Category**: Visit `/:category-slug` or `/:category/:subcategory-slug`
5. **Authentication**: Users can login at `/login` and register at `/register`

## Technical Notes

- **Search Logic**: Manual filter-based matching ensures category/subcategory queries work reliably
- **Automatic Organization**: Pages are automatically moved to their selected category on creation/update
- **Status Handling**: Blog posts and categories are auto-published when created
- **Mobile Responsive**: All templates include responsive navigation and layout
- **External CSS**: Stylesheets are linked from habereta.com CDN

## Future Enhancements

- Replace static weather widget with live API integration
- Add user authentication backend (currently form-only)
- Implement pagination for blog listings
- Add image galleries to blog posts
- Create admin dashboard for content management
- Add tags/labels to blog posts for better organization
