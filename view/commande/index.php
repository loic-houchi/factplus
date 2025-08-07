	<?php 
		$commandes=$commandedb->readAll();
	?>


	<section class="module">
		<div id="title_module">
			Liste des commandes
		</div>
		<hr/>
		<div id="menu_module">
			<a href="app.php?view=create_commande">
				Ajouter une commande
			</a>
		</div>
		<div id="elements">
			<table border="1" cellspacing="0" cellpadding="4">
				<tr>
					<th>N°</th>
					<th>REFERENCE</th>
					<th>ARTICLE</th>
					<th>CLIENT</th>
					<th>QUANTITE</th>
					<th>MONTANT</th>
					<th>STATUT</th>
					<th>DATE</th>
					<th>OPTIONS</th>
				</tr>
				<?php 
					if ($commandes != null && sizeof($commandes)>0):
						$count = 0;
						foreach ($commandes as $key => $commande)://$commande est la variable qui parcourt le tableau $commandes.
							$count++;
							$update_link= 'app.php?view=update_commande&key='.$commande->idcommande;
							$delete_link= 'controller/commandeController.php?action=delete&key='.$commande->idcommande;
				 ?>
				<tr>

				<tr>
					<td><?= $count ?></td>
					<td><?= $commande->reference?></td>
					<td><?= $commande->intitule?></td>
					<td><?= $commande->nom?></td>
					<td><?= $commande->qte?></td>
					<td><?= $commande->montant?></td>
					<td><?= $commande->statut?></td>
					<td><?= $commande->jour?></td>
					<td class="options">
						<a class="update" href="<?= $update_link ?>" >
							<i class="fas fa-pencil-alt"></i>
						</a>
						&nbsp;&nbsp;
						<a class="delete" href="<?= $delete_link ?>" >
							<i class="fas fa-trash"></i>
						</a>
					</td>

				</tr>
				<?php 
					endforeach;
				endif;

				?>
			</table>
		</div>
	</section>			