---
name: add-taxonomy
description: Create a new custom taxonomy for this WordPress theme. Use when the user asks to add a taxonomy, register categories/tags for a CPT, or create a new classification system.
---

# Add Custom Taxonomy

## When To Use

Use this skill when the task is to register a new custom taxonomy in `inc/taxonomies/`.

The taxonomy details are: $ARGUMENTS

## Steps

1. **Create the taxonomy registration file** at `inc/taxonomies/{taxonomy-slug}.php`

   Use this pattern (replace `{PluralName}` / `{SingularName}` / `{taxonomy-slug}` / `{post-type-slug}` with actual values):

   ```php
   <?php

   add_action('init', function (): void {
       $labels = [
           'name'                       => _x('{PluralName}', 'Taxonomy General Name', 'stheme'),
           'singular_name'              => _x('{SingularName}', 'Taxonomy Singular Name', 'stheme'),
           'menu_name'                  => __('{PluralName}', 'stheme'),
           'all_items'                  => __('All {PluralName}', 'stheme'),
           'parent_item'                => __('Parent {SingularName}', 'stheme'),
           'parent_item_colon'          => __('Parent {SingularName}:', 'stheme'),
           'new_item_name'              => __('New {SingularName} Name', 'stheme'),
           'add_new_item'               => __('Add New {SingularName}', 'stheme'),
           'edit_item'                  => __('Edit {SingularName}', 'stheme'),
           'update_item'                => __('Update {SingularName}', 'stheme'),
           'view_item'                  => __('View {SingularName}', 'stheme'),
           'separate_items_with_commas' => __('Separate {PluralName} with commas', 'stheme'),
           'add_or_remove_items'        => __('Add or remove {PluralName}', 'stheme'),
           'choose_from_most_used'      => __('Choose from the most used', 'stheme'),
           'popular_items'              => __('Popular {PluralName}', 'stheme'),
           'search_items'               => __('Search {PluralName}', 'stheme'),
           'not_found'                  => __('Not Found', 'stheme'),
           'no_terms'                   => __('No {PluralName}', 'stheme'),
           'items_list'                 => __('{PluralName} list', 'stheme'),
           'items_list_navigation'      => __('{PluralName} list navigation', 'stheme'),
       ];

       $args = [
           'labels'            => $labels,
           'hierarchical'      => false,
           'public'            => true,
           'show_ui'           => true,
           'show_admin_column' => true,
           'show_in_nav_menus' => true,
           'show_tagcloud'     => true,
           'show_in_rest'      => true,
       ];

       register_taxonomy('{taxonomy-slug}', ['{post-type-slug}'], $args);
   });
   ```

   The file is auto-loaded via `glob()` in `inc/taxonomies.php` — no manual require needed.

## Notes

- Set `'hierarchical' => true` for category-like (parent/child) taxonomies
- Set `'hierarchical' => false` for tag-like taxonomies
- The second argument to `register_taxonomy()` is an array of post type slugs the taxonomy applies to
- File name and taxonomy slug should use kebab-case
