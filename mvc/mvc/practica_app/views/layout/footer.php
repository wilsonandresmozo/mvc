</div><!-- /container -->

<!-- TODO 25: Agrega el indicador de capa MVC (igual que en la demo).
     Muestra en una cajita fija (position:fixed) qué Controller,
     Model y View se está usando en esta petición.
     Pista: usa $_GET['c'] y $_GET['a'] para construir el texto. -->

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0 small">
        LibroStore · ADSO PHP MVC 2026 &nbsp;|&nbsp;
        <a href="../enunciado.html" class="text-info text-decoration-none">Enunciado</a> &nbsp;|&nbsp;
        <a href="../teoria.html" class="text-info text-decoration-none">Teoría</a>
    </p>
</footer>

<div class="position-fixed bottom-0 end-0 bg-dark text-white p-2 small mb-2 me-2">
    <?php
    $c = $_GET['c'] ?? 'home';
    $a = $_GET['a'] ?? 'index';
    echo "Controller: $c | Acción: $a";
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
