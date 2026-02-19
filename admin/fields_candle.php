<label>Τίτλος<input name="title" value="<?= e($candle['title'] ?? '') ?>" required></label>
<label>Slug<input name="slug" value="<?= e($candle['slug'] ?? '') ?>"></label>
<label>Κατηγορία<select name="category_id"><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)($candle['category_id'] ?? 0)===(int)$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></label>
<label>Σύντομη περιγραφή<textarea name="short_description"><?= e($candle['short_description'] ?? '') ?></textarea></label>
<label>Περιγραφή<textarea name="description"><?= e($candle['description'] ?? '') ?></textarea></label>
<label>Νότες<input name="scent_notes" value="<?= e($candle['scent_notes'] ?? '') ?>"></label>
<label>Υλικά<input name="materials" value="<?= e($candle['materials'] ?? '') ?>"></label>
<label>Burn time<input name="burn_time" value="<?= e($candle['burn_time'] ?? '') ?>"></label>
<label>Μέγεθος<input name="size" value="<?= e($candle['size'] ?? '') ?>"></label>
<label>Cover<input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"></label>
<label><input type="checkbox" name="featured" <?= !empty($candle['featured']) ? 'checked' : '' ?>> Featured</label>
<label><input type="checkbox" name="is_active" <?= isset($candle) ? (!empty($candle['is_active']) ? 'checked' : '') : 'checked' ?>> Ενεργό</label>
