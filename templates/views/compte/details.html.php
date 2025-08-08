<main class="flex-1 overflow-y-auto p-6 bg-gray-50 h-screen">
    <div class="container mx-auto px-4 py-8 max-w-5xl">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <h1 class="text-3xl font-bold text-gray-800">Détails du Compte #<?= htmlspecialchars($compte->getId()) ?></h1>
            <a href="<?= WEB_ROOT ?>/compte" class="text-blue-600 hover:text-blue-800 transition">← Retour à la liste</a>
        </div>

        <!-- Compte Info -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-100">
            <h2 class="text-xl font-semibold mb-4">Informations du client</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700">
                <div>
                    <p><strong>Nom complet :</strong> <?= htmlspecialchars(($compte->nom ?? '') . ' ' . ($compte->prenom ?? '')) ?></p>
                    <p><strong>Téléphone :</strong> <?= htmlspecialchars($compte->getTelephone()) ?></p>
                </div>
                <div>
                    <p><strong>Solde :</strong> <?= number_format($compte->getSolde(), 0, ',', ' ') ?> F CFA</p>
                    <p><strong>Statut :</strong>
                        <?php
                            $color = strtolower($compte->getStatut()->value) === 'actif' ? 'green' : 'red';
                        ?>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-<?= $color ?>-100 text-<?= $color ?>-800">
                            <?= htmlspecialchars($compte->getStatut()->value) ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Dernières Transactions -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <h2 class="text-xl font-semibold p-6 border-b border-gray-100">10 Dernières Transactions</h2>
            <?php if (empty($transactions)): ?>
                <p class="p-6 text-center text-gray-500">Aucune transaction trouvée.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Compte Source</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Compte Destination</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($transactions as $transaction): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-blue-600"><?= htmlspecialchars($transaction->getId()) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($transaction->getDateTransaction()))) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= $transaction->getMontant() ?> F CFA</td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($transaction->getType()?->value ?? '') ?></td> 
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($transaction->getCompteSource()) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($transaction->getCompteDestinatoion()) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
