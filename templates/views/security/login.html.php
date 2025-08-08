<div class="bg-white shadow-xl rounded-xl flex overflow-hidden w-full md:w-3/4 lg:w-1/2 xl:w-1/3">
  <div class="w-full p-6">
    <div class="mb-14">
    <h2 class="text-sm font-medium text-gray-800">Bienvenue dans <span class="text-red-500">maxit 221</span> </h2>
    <p class="text-gray-700 font-medium text-lg"><i class="ri-shield-keyhole-line"></i> Connexion</p>
    </div>

    <form action="<?= url('/login') ?>" method="POST" class="space-y-5">
      <div>
        <label for="email" class="block text-gray-700 font-medium mb-1 text-sm">Email</label>
        <input type="text" id="email" name="email"
          value="<?= htmlspecialchars($old['email'] ?? '') ?>"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
          placeholder="Entrez votre adresse mail"
           />
        <?php if (!empty($errors['email'])): ?>
          <p class="text-red-500 text-sm mt-1"><?= htmlspecialchars($errors['email']) ?></p>
        <?php endif; ?>
      </div>

      <div>
        <label for="password" class="block text-gray-700 font-medium mb-1 text-sm">Mot de passe</label>
        <input type="password" id="password" name="password"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
          placeholder="Entrez votre mot de passe"
           />
        <?php if (!empty($errors['password'])): ?>
          <p class="text-red-500 text-sm mt-1"><?= htmlspecialchars($errors['password']) ?></p>
        <?php endif; ?>
      </div>

      <?php if (!empty($errors['auth'])): ?>
        <div class="p-3 bg-red-100 text-red-700 rounded-lg text-center">
          <?= htmlspecialchars($errors['auth']) ?>
        </div>
      <?php endif; ?>


      <button type="submit" class="w-full bg-red-500 hover:bg-red-400 text-white font-semibold rounded-lg py-3 hover:cursor-pointer transition">
        Se connecter
      </button>
    </form>

  </div>
</div>