
	<?php 

		$users=$userdb->readAll();

	 ?>


	<section class="module">
		<div id="title_module">
			Liste des utilisateurs
		</div>
		<hr/>
		<div id="menu_module">
			<a href="app.php?view=create_user">
				Ajouter un utisateur
			</a>
		</div>
		<div id="elements">
			<table border="1" cellspacing="0" cellpadding="4">
				<tr>
					<th>N°</th>
					<th>NOM</th>
					<th>TELEPHONE</th>
					<th>ADRESSE</th>
					<th>ROLE</th>
					<th>OPTIONS</th>
				</tr>

				<?php 
					if ($users != null && sizeof($users)>0):
						$count = 0;
						foreach ($users as $key => $user)://$user est la variable qui parcourt le tableau $users.
							$count++;
				 ?>
				 <tr>
					<td><?= $count ?></td>
					<td><?= $user->nom?></td>
					<td><?= $user->telephone?></td>
					<td><?= $user->adresse?></td>
					<td><?= $user->role?></td>
					<td class="options">
						<a class="update" href="#" >
							<i class="fas fa-pencil-alt"></i>
						</a>
						&nbsp;&nbsp;
						<a class="delete" href="#" >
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