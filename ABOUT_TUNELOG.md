# TuneLog — Project Context

## 1. Project Overview

**TuneLog** is a personal editorial music publication inspired by Pitchfork.

**Tagline:** Music deserves more than a playlist.

The platform allows a single author to publish album reviews, music essays, rankings and music recommendations. Visitors can browse all published content without registering or logging in.

This is also a learning and portfolio project focused on PHP, CodeIgniter 4, MySQL and web development.

## 2. Technology Stack

- **Backend:** PHP, CodeIgniter 4
- **Database:** MySQL
- **Frontend:** HTML, plain CSS, vanilla JavaScript
- **API:** Spotify Web API (Client Credentials flow)

The project uses CodeIgniter's MVC architecture, including Controllers, Models, Views, Migrations and Filters.

## 3. Core Features

### Public Website

- Homepage featuring latest and featured reviews.
- Album review archive and individual review pages.
- Article archive and individual article pages.
- Album archive with search and filters.
- Artist archive and detail pages.
- Genre categorisation.
- About page.
- Responsive desktop and mobile layouts.

### Admin Dashboard

- Administrator login and authentication.
- Dashboard.
- Album CRUD.
- Artist CRUD.
- Genre CRUD.
- Review CRUD.
- Article CRUD.
- Draft and published content management.
- Album artwork management.

There is only one administrator. Public registration, comments, community ratings and user accounts are not required.

## 4. Database Structure

Main tables:

- `admins`
- `artists`
- `albums`
- `genres`
- `album_genres`
- `reviews`
- `articles`

Key relationships:

- One artist has multiple albums.
- Albums can belong to multiple genres.
- One album has one review.
- Reviews belong to albums.

## 5. Design Direction

TuneLog uses a neo-brutalist editorial aesthetic inspired by independent music magazines.

**Colour palette:**

- Cream: `#f5f0e6`
- Black: `#171717`
- Lime: `#c7f36b`
- Pink: `#f7c8d9`
- Yellow: `#ffd84d`
- White

Design characteristics include bold typography, thick black borders, offset shadows, prominent album artwork and strong editorial layouts.

## 6. Implementation Status

The following features have been implemented based on the latest recorded milestones:

- CodeIgniter 4 and MySQL setup.
- Database migrations and seed data.
- Public homepage, reviews, articles, albums, artists and about pages.
- Admin authentication and dashboard.
- CRUD functionality for albums, artists, genres, reviews and articles.
- Search and filtering for the album archive.
- Spotify album search integration.

### Spotify Integration

Spotify search is available when creating albums in the admin dashboard.

It retrieves album titles, artists, release dates, artwork URLs and Spotify links. Selecting a result can populate matching album information.

Spotify genres and record labels are entered manually. Artwork must follow Spotify's attribution and linking requirements.

## 7. Current Development Priorities

1. Implement an album artwork upload system.
2. Improve the review editor with rich-text formatting.
3. Implement Spotify API error handling and token caching.
4. Improve mobile responsiveness.
5. Perform application testing and prepare for deployment.

Some proposed improvements have not yet been confirmed as implemented. Check the existing code before making changes.

## 8. Instructions for the AI Agent

When working on TuneLog:

- Inspect existing files before modifying anything.
- Preserve the existing CodeIgniter 4 architecture.
- Reuse existing functionality instead of rebuilding it.
- Follow CodeIgniter conventions and secure coding practices.
- Provide exact file paths and clear code instructions.
- Explain the purpose of changes.
- Work incrementally, implementing one feature at a time.
- Wait for the user to test and confirm before proceeding.

Avoid unnecessary frameworks, dependencies or features that do not support the project's main purpose.

## 9. Main Project Goal

The primary workflow should be:

1. Administrator logs in.
2. Creates or selects an album.
3. Enters album information and artwork.
4. Writes a review.
5. Saves it as a draft or publishes it.
6. The published review appears on the public website.

**The goal is to build a functional personal music publication that the owner can genuinely use to publish music reviews and articles.**
