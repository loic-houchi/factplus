	<section class="module">
		<div id="title_module">
			Ajouter un article
		</div>
		<hr/>
		<div id="menu_module">
			<a href="app.php?view=article">
				Liste des articles
			</a>
		</div>
		<form name="form" method="POST" action="controller/articleController.php?action=create">
			<fieldset>
				<legend>
					Informations sur l'article
				</legend>

				<p class="field">
					<label for="intitule">
						Entrez l'intitulé
					</label>
					<br/>
					<input type="text" name="intitule" id="intitule" required>
				</p>

				<p class="field">
					<label for="pu">
						Entrez le Prix unitaire (FCFA)
					</label>
					<br/>
					<input type="text" name="pu" id="pu" required>
				</p>

				<p class="field">
					<label for="stock">
						Entrez le Stock
					</label>
					<br/>
					<input type="number" name="stock" id="stock" value="1" min=1 required>
				</p>

				<p class="button">
					<input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer"required>
				</p>


				</fieldset>
		</form>	
	</section>