<form action="register.php" method="POST">
  <!-- First Name -->
  <div>
    <label for="first_name">First Name:</label>
    <input type="text" id="first_name" name="first_name" 
           value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required>
    <?php if (isset($errors['first_name'])): ?>
      <span class="error"><?= $errors['first_name'] ?></span>
    <?php endif; ?>
  </div>

  <!-- Last Name -->
  <div>
    <label for="last_name">Last Name:</label>
    <input type="text" id="last_name" name="last_name" 
           value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
    <?php if (isset($errors['last_name'])): ?>
      <span class="error"><?= $errors['last_name'] ?></span>
    <?php endif; ?>
  </div>

  <!-- Address -->
  <div>
    <label for="address">Address:</label>
    <textarea id="address" name="address" rows="4" cols="30"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
  </div>

  <!-- Country -->
  <div>
    <label for="country">Country:</label>
    <input type="text" id="country" name="country" 
           value="<?= htmlspecialchars($_POST['country'] ?? '') ?>">
  </div>

  <!-- Gender -->
  <div>
    <label>Gender:</label>
    <?php $gender = $_POST['gender'] ?? ''; ?>
    
    <input type="radio" id="male" name="gender" value="male" 
          <?= $gender === 'male' ? 'checked' : '' ?> required>
    <label for="male">Male</label>
    
    <input type="radio" id="female" name="gender" value="female" 
          <?= $gender === 'female' ? 'checked' : '' ?> required>
    <label for="female">Female</label>

    <?php if (isset($errors['gender'])): ?>
      <span class="error"><?= $errors['gender'] ?></span>
    <?php endif; ?>
  </div>

  <!-- Skills -->
  <div>
    <label>Skills:</label>
    <?php $selected_skills = $_POST['skills'] ?? []; ?>
    <input type="checkbox" id="php" name="skills[]" value="php" <?= in_array('php', $selected_skills) ? 'checked' : '' ?>>
    <label for="php">PHP</label>
    
    <input type="checkbox" id="j2se" name="skills[]" value="j2se" <?= in_array('j2se', $selected_skills) ? 'checked' : '' ?>>
    <label for="j2se">J2SE</label>
    
    <input type="checkbox" id="mysql" name="skills[]" value="mysql" <?= in_array('mysql', $selected_skills) ? 'checked' : '' ?>>
    <label for="mysql">MySQL</label>
    
    <input type="checkbox" id="postgresql" name="skills[]" value="postgresql" <?= in_array('postgresql', $selected_skills) ? 'checked' : '' ?>>
    <label for="postgresql">PostgreSQL</label>
  </div>

  <!-- Username -->
  <div>
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" 
           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
    <?php if (isset($errors['username'])): ?>
      <span class="error"><?= $errors['username'] ?></span>
    <?php endif; ?>
  </div>

  <!-- Password -->
  <div>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required minlength=6>
    <?php if (isset($errors['password'])): ?>
      <span class="error"><?= $errors['password'] ?></span>
    <?php endif; ?>
  </div>

  <!-- Department -->
  <div>
    <label for="department">Department:</label>
    <select id="department" name="department">
      <option value="opensource" selected>OpenSource</option>
      <option value="it">IT</option>
      <option value="hr">HR</option>
    </select>
  </div>

  <!-- Captcha -->
  <div>
    <label for="captcha">Captcha:</label>
    <p><strong>ABC12</strong></p>
    <input type="text" id="captcha" name="captcha" required>
    <!-- Add these lines below -->
    <?php if (isset($errors['captcha'])): ?>
      <span class="error"><?= $errors['captcha'] ?></span>
    <?php endif; ?>
  </div>

  <!-- Form Actions -->
  <div style="margin-top: 20px;">
    <button type="submit">Submit</button>
    <button type="reset" onclick="window.location.href='register.php'">Reset</button>
  </div>
</form>