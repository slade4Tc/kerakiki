<label>Όνομα<input name="name" value="<?= e($category['name'] ?? '') ?>" required></label>
<label>Slug<input name="slug" value="<?= e($category['slug'] ?? '') ?>"></label>
<label>Περιγραφή<textarea name="description"><?= e($category['description'] ?? '') ?></textarea></label>
<label>Sort order<input type="number" name="sort_order" value="<?= e((string)($category['sort_order'] ?? 0)) ?>"></label>
<label>Image<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
