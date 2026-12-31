-- Seed data for Inkwell CMS (works on both PostgreSQL and MySQL)
-- Run AFTER the database_setup file for your database engine.

BEGIN;

INSERT INTO posts (user_id, title, slug, content, published) VALUES
    (1, 'Welcome to Inkwell', 'welcome-to-inkwell',
    'This is the very first post on our brand new blog. Over the coming weeks we will share updates, tutorials and stories about how Inkwell is built.', TRUE),
    (1, 'Why We Built Our Own CMS', 'why-we-built-our-own-cms',
    'Most blogging platforms are either too heavy or too limited. In this post we explain the trade-offs that led us to build a small, focused CMS from scratch.', TRUE),
    (1, 'Designing a Database Schema for a Blog', 'designing-a-database-schema-for-a-blog',
    'Users, posts, tags and a junction table: a short walkthrough of the decisions behind our relational schema.', FALSE),
    (1, 'Draft: Upcoming Features', 'draft-upcoming-features',
'A rough outline of features we are considering: search, an RSS feed and scheduled publishing.', FALSE);

INSERT INTO tags (name) VALUES
    ('welcome'),
    ('engineering'),
    ('database'),
    ('meta');

INSERT INTO posts_tags (post_id, tag_id) VALUES
     (1, 1),
     (1, 4),
     (2, 2),
     (2, 4),
     (3, 2),
     (3, 3);

COMMIT;
