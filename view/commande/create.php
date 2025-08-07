		<?php 
		// Ces lignes vont permettrent de charger les differents select.
			$articles=$articledb->readAll();
			$users=$userdb->readAll();
		 ?>


	<section class="module">
		<div id="title_module">
			Ajouter une commande
		</div>
		<hr/>
		<div id="menu_module">
			<a href="app.php?view=commande">
				Liste des commandes
			</a>
		</div>
		<form name="form" method="POST" action="controller/commandeController.php?action=create">
			<fieldset>
				<legend>
					Informations sur la commande
				</legend>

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
					<input type="number" name="qte" id="qte" min=1 required>
				</p>

				<p class="field">
					<label for="statut">
						Quel est l'état de la commande ?
					</label>
					<br/>
					<select name="statut" id="statut">
						<option value="En cours" selected>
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
					<input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer"required>
				</p>


				</fieldset>
		</form>	
	</section>