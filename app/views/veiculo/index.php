<?php
$pageTitle = 'Veículos | Gestão de Veículos';
require 'app/views/layout/header.php';
$isLoggedIn = !empty($_SESSION['user']);
$favoritosIds = $data['favoritosIds'] ?? [];
?>
<section class="page-heading">
  <div>
    <p class="eyebrow">Catálogo</p>
    <h1>Lista de Veículos</h1>
  </div>
  <?php if ($isLoggedIn) { ?>
    <a class="button with-icon" href="<?php echo $url_alias; ?>/veiculo/create">
      <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 12h14"/>
        <path d="M12 5v14"/>
      </svg>
      <span>Adicionar veículo</span>
    </a>
  <?php } else { ?>
    <a class="button button-secondary with-icon" href="<?php echo $url_alias; ?>/auth/login">
      <span>Inicia sessão para gerir veículos</span>
    </a>
  <?php } ?>
</section>

<?php
if (!empty($_SESSION['flash_notice'])) {
  echo '<p class="notice" role="status">' . htmlspecialchars($_SESSION['flash_notice']) . '</p>';
  unset($_SESSION['flash_notice']);
}

if (isset($data['info']) && isset($data['type'])) {
  $type = $data['type'];
  switch ($type) {
    case 'INSERT':
      echo '<p class="notice" role="status">Veículo - ' . htmlspecialchars($data['info']['marca']) . ' - inserido com sucesso.</p>';
      break;
    case 'UPDATE':
      echo '<p class="notice" role="status">A informação do veículo - ' . htmlspecialchars($data['info']['marca']) . ' - foi atualizada.</p>';
      break;
    case 'DELETE':
      echo '<p class="notice" role="status">O veículo - ' . htmlspecialchars($data['info']['marca']) . ' - foi eliminado.</p>';
      break;
  }
}
?>

<?php if (empty($data['veiculos'])) { ?>
  <p class="empty-state">Ainda não existem veículos no catálogo.</p>
<?php } else { ?>
  <section class="filter-bar" aria-label="Filtrar veículos">
    <div class="filter-group filter-search">
      <label for="search-veiculos" class="sr-only">Pesquisar veículos</label>
      <input
        type="search"
        id="search-veiculos"
        placeholder="Pesquisar por marca, país ou ano..."
        autocomplete="off"
      >
    </div>

    <div class="filter-group filter-category">
      <label for="filter-categoria" class="sr-only">Filtrar por categoria</label>
      <select id="filter-categoria">
        <option value="">Todas as categorias</option>
        <?php foreach ($data['categorias'] as $categoria) {
          $catNome = $categoria['categoria'];
        ?>
          <option value="<?php echo htmlspecialchars(mb_strtolower($catNome, 'UTF-8')); ?>">
            <?php echo htmlspecialchars($catNome); ?>
          </option>
        <?php } ?>
      </select>
    </div>

    <?php if ($isLoggedIn) { ?>
      <button type="button" id="filter-favorites" class="button-secondary fav-filter-btn with-icon" aria-pressed="false">
        <svg class="ui-icon ui-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
        </svg>
        <span>Só os meus favoritos</span>
      </button>
    <?php } ?>

    <button type="button" id="clear-filters" class="button-secondary with-icon" hidden>
      <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M18 6 6 18"/>
        <path d="m6 6 12 12"/>
      </svg>
      <span>Limpar filtros</span>
    </button>
  </section>

  <p id="results-counter" class="results-counter" aria-live="polite">
    A mostrar <?php echo count($data['veiculos']); ?> veículo(s)
  </p>

  <div id="vehicle-grid" data-base-url="<?php echo htmlspecialchars($url_alias); ?>">
    <?php foreach ($data['categorias'] as $categoria) {
      $categoriaId = (int)$categoria['id'];
      $catNome = $categoria['categoria'];
      $catValue = mb_strtolower($catNome, 'UTF-8');
      $veiculosCategoria = $data['veiculosPorCategoria'][$categoriaId] ?? [];

      if (empty($veiculosCategoria)) {
        continue;
      }

      $catTheme = 'default';
      $sectionTitle = 'Veículos: ' . $catNome;
      if (str_contains($catValue, 'terrestre')) {
        $catTheme = 'terrestre';
        $sectionTitle = 'Veículos terrestres';
      } elseif (str_contains($catValue, 'mar') || str_contains($catValue, 'aqu') || str_contains($catValue, 'naut')) {
        $catTheme = 'maritimo';
        $sectionTitle = 'Veículos marítimos';
      } elseif (str_contains($catValue, 'aer') || str_contains($catValue, 'aér') || str_contains($catValue, 'av')) {
        $catTheme = 'aereo';
        $sectionTitle = 'Veículos aéreos';
      }
    ?>
      <section class="vehicle-category-section" aria-labelledby="category-title-<?php echo $categoriaId; ?>">
        <h2 class="vehicle-category-heading" id="category-title-<?php echo $categoriaId; ?>">
          <?php echo htmlspecialchars($sectionTitle); ?>
        </h2>
        <ul class="vehicle-grid">
          <?php foreach ($veiculosCategoria as $veiculo) {
            $veiculoId = (int)$veiculo['id'];
            $isFav = in_array($veiculoId, $favoritosIds, true);
            $searchText = mb_strtolower(
              $veiculo['marca'] . ' ' . $veiculo['pais_origem'] . ' ' . $veiculo['ano_fundacao'] . ' ' . $veiculo['categoria'],
              'UTF-8'
            );
            $categoriaValue = mb_strtolower($veiculo['categoria'], 'UTF-8');

            $marcaSlugSource = $veiculo['marca'];
            if (function_exists('iconv')) {
              $marcaTransliterada = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $marcaSlugSource);
              if ($marcaTransliterada !== false) {
                $marcaSlugSource = $marcaTransliterada;
              }
            }
            $marcaSlug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($marcaSlugSource)), '-');
            $imageFolders = [
              'terrestre' => 'terrestres',
              'aereo'     => 'aereos',
              'maritimo'  => 'maritimos'
            ];
            $imageFolder = $imageFolders[$catTheme] ?? null;
            $imagePath = null;
            if ($imageFolder !== null) {
              foreach (['webp', 'jpg', 'jpeg', 'png'] as $imageExtension) {
                $candidatePath = 'assets/images/catalogo/' . $imageFolder . '/' . $marcaSlug . '.' . $imageExtension;
                if (is_file(__DIR__ . '/../../../' . $candidatePath)) {
                  $imagePath = $candidatePath;
                  break;
                }
              }
            }
          ?>
            <li
              class="vehicle-card"
              data-id="<?php echo $veiculoId; ?>"
              data-search="<?php echo htmlspecialchars($searchText); ?>"
              data-categoria="<?php echo htmlspecialchars($categoriaValue); ?>"
              data-favorited="<?php echo $isFav ? '1' : '0'; ?>"
            >
              <div class="vehicle-card-visual theme-<?php echo $catTheme; ?>">
                <?php if ($imagePath !== null) { ?>
                  <img
                    class="vehicle-card-image"
                    src="<?php echo htmlspecialchars($url_alias . '/' . $imagePath, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?php echo htmlspecialchars('Imagem da marca ' . $veiculo['marca'], ENT_QUOTES, 'UTF-8'); ?>"
                    loading="lazy"
                    decoding="async"
                  >
                <?php } ?>
                <div
                  class="vehicle-image-placeholder"
                  <?php echo $imagePath !== null ? 'hidden' : ''; ?>
                  aria-label="<?php echo htmlspecialchars('Imagem não disponível para ' . $veiculo['marca'], ENT_QUOTES, 'UTF-8'); ?>"
                >
                <?php if ($catTheme === 'maritimo') { ?>
                  <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                    <path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/>
                    <path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/>
                    <path d="M12 10v4"/>
                    <path d="M12 2v3"/>
                  </svg>
                <?php } elseif ($catTheme === 'aereo') { ?>
                  <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                  </svg>
                <?php } else { ?>
                  <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
                    <circle cx="7" cy="17" r="2"/>
                    <path d="M9 17h6"/>
                    <circle cx="17" cy="17" r="2"/>
                  </svg>
                <?php } ?>
                  <span>Imagem não disponível</span>
                </div>

                <div class="banner-right-group">
                  <span class="category-badge badge-<?php echo $catTheme; ?>">
                    <?php echo htmlspecialchars($veiculo['categoria']); ?>
                  </span>

                  <?php if ($isLoggedIn) { ?>
                    <button
                      type="button"
                      class="fav-btn<?php echo $isFav ? ' is-favorited' : ''; ?>"
                      data-id="<?php echo $veiculoId; ?>"
                      aria-pressed="<?php echo $isFav ? 'true' : 'false'; ?>"
                      aria-label="<?php echo $isFav ? 'Remover dos favoritos' : 'Adicionar aos favoritos'; ?>"
                      title="<?php echo $isFav ? 'Remover dos favoritos' : 'Guardar nos favoritos'; ?>"
                    >
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                      </svg>
                    </button>
                  <?php } ?>
                </div>
              </div>

              <div class="vehicle-card-content">
                <h2>
                  <a class="card-main-link" href="<?php echo $url_alias; ?>/veiculo/get/<?php echo $veiculoId; ?>">
                    <?php echo htmlspecialchars($veiculo['marca']); ?>
                  </a>
                </h2>
                <p><?php echo htmlspecialchars($veiculo['pais_origem']); ?> <span aria-hidden="true">·</span> <?php echo htmlspecialchars($veiculo['ano_fundacao']); ?></p>
              </div>

              <?php if ($isLoggedIn) { ?>
                <div class="card-actions">
                  <a class="action-link with-icon" href="<?php echo $url_alias; ?>/veiculo/update/<?php echo $veiculoId; ?>">
                    <svg class="ui-icon ui-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                      <path d="m15 5 4 4"/>
                    </svg>
                    <span>Editar</span>
                  </a>

                  <a class="action-link delete-link with-icon" href="<?php echo $url_alias; ?>/veiculo/delete/<?php echo $veiculoId; ?>" data-confirm="Tens a certeza de que pretendes eliminar este veículo?">
                    <svg class="ui-icon ui-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M3 6h18"/>
                      <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                      <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    </svg>
                    <span>Eliminar</span>
                  </a>
                </div>
              <?php } ?>
            </li>
          <?php } ?>
        </ul>
      </section>
    <?php } ?>
  </div>

  <div id="no-results-message" class="empty-state" hidden>
    <p>Nenhum veículo encontrado com os filtros aplicados.</p>
    <button type="button" id="reset-empty-filters" class="button-secondary">Mostrar todos os veículos</button>
  </div>
<?php } ?>
<?php require 'app/views/layout/footer.php'; ?>
