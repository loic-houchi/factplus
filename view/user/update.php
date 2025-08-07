	<section class="module">
		<div id="title_module">
			Modifier un utilisateur
		</div>
		<hr/>
		<div id="menu_module">
			<a href="app.php?view=user">
				Liste des Utilsateurs
			</a>
		</div>
		<form name="form" method="POST" action="#">
			<fieldset>
				<legend>
					Informations sur l'utilisateur
				</legend>

				<p class="field">
					<label for="iduser">
						ID
					</label>
					<br/>
					<input type="text" name="iduser" id="iduser" required readonly><!-- l'attribut readonly permet de ne pas modifier un champ.Ce champ est en lecture seule. -->
				</p>

				<p class="field">
					<label for="nom">
						Entrez le nom
					</label>
					<br/>
					<input type="text" name="nom" id="nom" required>
				</p>

				<p class="field">
					<label for="telephone">
						Entrez le numero de téléphone
					</label>
					<br/>
					<input type="tel" name="telephone" id="telephone" required>
				</p>

				<p class="field">
					<label for="adresse">
						Entrez votre adresse
					</label>
					<br/>
					<textarea name="adresse" id="adresse" placeholder="Donnez en quelques mots votre localisation"></textarea>
				</p>

				<p class="field">
					<label for="username">
						Entrez le nom d'utilisateur
					</label>
					<br/>
					<input type="text" name="username" id="username" required>
				</p>

				<p class="field">
					<label for="password">
						Entrez le mot de passe
					</label>
					<br/>
					<input type="password" name="password" id="password" required>
				</p>

				<p class="field">
					<label for="role">
						Sélectionnez le rôle 
					</label>
					<br/>
					<select>
						<option value="Admin">
							Admin
						</option>
						<option value="Service">
							Service
						</option>
						<option value="Client" selected>
							Client
						</option>
					</select>
				</p>

				<p class="button">
					<input type="submit" name="modifier" id="modifier" value="Modifier"required>
				</p>


				</fieldset>
		</form>	
	</section>