	<?php 
			$articles=$articledb->readAll();
			$users=$userdb->readAll();
			$idcommande= $_GET['key'];
			$commande= $commandedb->read($idcommande);
	?>

	<section class="module">
		<div id="title_module">
			Modifier une commande
		</div>
		<hr/>
		<div id="menu_module">
			<a href="app.php?view=commande">
				Liste des commandes
			</a>
		</div>
		<form name="form" method="POST" action="#">
			<fieldset>
				<legend>
					Informations sur la commande
				</legend>

				<p class="field">
					<label for="idcommande">
						ID
					</label>
					<br/>
					<input type="text" name="idcommande" id="idcommande" required readonly  value="<?= $commande->idcommande?>"><!-- l'attribut readonly permet de ne pas modifier un champ.Ce champ est en lecture seule. -->
				</p>

				<p class="field">
					<label for="idarticle">
						Sélectionnez l'article
					</label>
					<br/>
					<select name="idarticle" id="idarticle">
						<?php 
							if ($articles != null && sizeof($articles)>0): 
								foreach ($articles as $article):
						?>
						<option value="<?= $article->idarticle?>">
							<?= $article->intitule?>
							(<?= $article->pu?> FCFA)
						</option>
						<?php 
							endforeach;
						endif;
						?>
					</select>
				</p>

				<p class="field">
					<label for="iduser">
						Sélectionnez le Client
					</label>
					<br/>
					<select name="iduser" id="iduser">
						<?php 
							if ($users != null && sizeof($users)>0): 
								foreach ($users as $user):
						?>
						<option value="<?= $user->iduser?>">
							<?= $user->nom?>
							(<?= $user->telephone?>)
						</option>
						<?php 
							endforeach;
						endif;
						?>
					</select>
				</p>

				<p class="field">
					<label for="qte">
						Entrez la quantité
					</label>
					<br/>
					<input type="number" name="qte" id="qte" required  value="<?= $commande->qte?>">
				</p>

				<p class="field">
					<label for="statut">
						Quel est l'état de la commande ?
					</label>
					<br/>
					<select name="statut" id="statut">
						<option value="<?= $commande->statut?>" selected class="hide">
							<?= $commande->statut?>
						</option>
						<option value="En cours" >
							En cours
						</option>
						<option value="Validée">
							Validée
						</option>
						<option value="Annulée">
							Annulée
						</option>
					</select>
				</p>

				<p class="button">
					<input type="submit" name="modifier" id="modifier" value="Modifier"required>
				</p>


				</fieldset>
		</form>	
	</section>