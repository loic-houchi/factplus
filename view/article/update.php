	<?php 

		$idarticle= $_GET['key'];
		$article= $articledb->read($idarticle);
	?>	
	

	<section class="module">
		<div id="title_module">
			Modifier un article
		</div>
		<hr/>
		<div id="menu_module">
			<a href="app.php?view=article">
				Liste des articles
			</a>
		</div>
		<form name="form" method="POST" action="controller/articleController.php?action=update">
			<fieldset>
				<legend>
					Informations sur l'article
				</legend>

				<p class="field hide">
					<label for="idarticle">
						ID
					</label>
					<br/>
					<input type="text" name="idarticle" id="idarticle" required readonly value="<?= $article->idarticle?>"><!-- l'attribut readonly permet de ne pas modifier un champ.Ce champ est en lecture seule. -->
				</p>

				<p class="field">
					<label for="intule">
						Entrez l'intitulé
					</label>
					<br/>
					<input type="text" name="intitule" id="intule" required value="<?= $article->intitule?>">
				</p>

				<p class="field">
					<label for="pu">
						Entrez le Prix unitaire (FCFA)
					</label>
					<br/>
					<input type="text" name="pu" id="pu" required value="<?= $article->pu?>">
				</p>

				<p class="field">
					<label for="stock">
						Entrez le Stock
					</label>
					<br/>
					<input type="number" name="stock" id="stock" value="1" min=1 required value="<?= $article->stock?>">
				</p>

				<p class="button">
					<input type="submit" name="modifier" id="modifier" value="Modifier"required>
				</p>


				</fieldset>
		</form>	
	</section>