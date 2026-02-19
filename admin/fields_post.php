<label>Τίτλος<input name="title" value="<?= e($post['title'] ?? '') ?>" required></label>
<label>Slug<input name="slug" value="<?= e($post['slug'] ?? '') ?>"></label>
<label>Excerpt<textarea name="excerpt"><?= e($post['excerpt'] ?? '') ?></textarea></label>
<label>Content (rich text HTML)<textarea name="content" rows="12"><?= e($post['content'] ?? '') ?></textarea></label>
<label>Cover<input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"></label>
<label><input type="checkbox" name="is_published" <?= !empty($post['is_published']) ? 'checked' : '' ?>> Δημοσιευμένο</label>
