	<?php 

		$articles=$articledb->readAll();

	 ?>


	<section class="module">
		<div id="title_module">
			Liste des articles
		</div>
		<hr/>
		<div id="menu_module">
			<a href="app.php?view=create_article">
				Ajouter un article
			</a>
		</div>
		<div id="elements">
			<table border="1" cellspacing="0" cellpadding="4">
				<tr class="elements">
					<th>N°</th>
					<th>INTITULE</th>
					<th>PRIX UNITAIRE</th>
					<th>STOCK</th>
					<th>OPTIONS</th>
				</tr>
				<?php 
					if ($articles != null && sizeof($articles)>0):
						$count = 0;
						foreach ($articles as $key => $article)://$article est la variable qui parcourt le tableau $articles.
							$count++;
							$update_link= 'app.php?view=update_article&key='.$article->idarticle;
							$delete_link= 'controller/articleController.php?action=delete&key='.$article->idarticle;
				 ?>
				<tr>
					<td><?= $count ?></td>
					<td><?= $article->intitule?></td>
					<td><?= $article->pu?></td>
					<td><?= $article->stock?></td>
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