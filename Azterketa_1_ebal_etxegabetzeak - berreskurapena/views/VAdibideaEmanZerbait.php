<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laguntza juridikorako plataforma - Auziak eta ekarpenak</title>

    <!-- Bootstrap 5 CSS Bakarrik -->
    <link href="views/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #27ae60;
        }

        body {
            background-color: #f8f9fa;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        h1 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .litigio-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .table th {
            background-color: #f8f9fa;
            color: var(--primary-color);
            font-weight: 600;
            border-bottom: 2px solid #e3e6f0;
        }

        .badge-estado {
            font-size: 0.85rem;
            padding: 0.4em 0.8em;
        }
    </style>
</head>
<body>
    <div class="container">
        <!--Cabecera y Botones de Acción-->
        <div class="row mb-4">
            <div class="col">
                <h1>Etxegabetze-auzien eta funts kolektiboaren kudeaketa</h1>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Auzi berria erregistratu
                    </a>
                    <a href="views/EkarpenaErregistratu.php" class="btn btn-outline-secondary">
                        <i class="bi bi-heart me-1"></i> Ekarpena erregistratu
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
        <?php
        foreach ($data as $row) {
            echo'<div class="card mb-4">';
                    echo'<div class="card-header bg-white py-3">';
                        echo'<div class="litigio-header">';
                            echo'<span>';
                                echo'<strong>' . $row['id_auzia'] . ':</strong>' . $row['kaltetutako_familia'] . '—';
                                echo'<i>' . $row['etxebizitza_helbidea'] . '(' . $row['hiria'] . ')</i>';
                            echo'</span>';
                            echo'<div>';
                                echo'<span class="badge bg-warning text-dark me-3 badge-estado">' . $row['egoera'] . '</span>';
                                echo'<span class="text-muted me-3">';
                                    echo'Helburua: ' . $row['aurreikusitako_lege_gastuak'] . '';
                                    echo'(Bildutakoa: 50,00 €)';
                                echo'</span>';
                                echo'<a href="" class="btn btn-outline-primary btn-sm me-1" title="Auzia ikusi">';
                                    echo'<i class="bi bi-eye"> Ekarpenak ikusi</i>';
                                echo'</a>';
                            echo'</div>';
                        echo'</div>';
                    echo'</div>';
                echo'</div>';
            
    }
        ?>
        </div>
        </div>
        <!--Lista General de Litigios>
        <div class="row">
            <div class="col">
                <div class="card mb-4">
                    <div class="card-header bg-white py-3">
                        <div class="litigio-header">
                            <span>
                                <strong>ID #3:</strong> Martínez López familia —
                                <i>Calle de la Cruz 8, 3ºC (Valencia)</i>
                            </span>
                            <div>
                                <span class="badge bg-warning text-dark me-3 badge-estado">Izapidetzen</span>
                                <span class="text-muted me-3">
                                    Helburua: 3.100,00 €
                                    (Bildutakoa: 50,00 €)
                                </span>
                                <a href="" class="btn btn-outline-primary btn-sm me-1" title="Auzia ikusi">
                                    <i class="bi bi-eye"> Ekarpenak ikusi</i>
                                </a>

                            </div>
                        </div>
                    </div>

                </div>
                <div class="card mb-4">
                    <div class="card-header bg-white py-3">
                        <div class="litigio-header">
                            <span>
                                <strong>ID #2:</strong> Ahmed Benali familia —
                                <i>Avenida del Sur 12, 1ºA (Barcelona)</i>
                            </span>
                            <div>
                                <span class="badge bg-success me-3 badge-estado">Geldiarazita</span>
                                <span class="text-muted me-3">
                                    Helburua: 1.800,00 €
                                    (Bildutakoa: 800,00 €)
                                </span>
                                <a href="" class="btn btn-outline-primary btn-sm me-1" title="Auzia ikusi">
                                    <i class="bi bi-eye"> Ekarpenak ikusi</i>
                                </a>

                            </div>
                        </div>
                    </div>

                </div>
                <div class="card mb-4">
                    <div class="card-header bg-white py-3">
                        <div class="litigio-header">
                            <span>
                                <strong>ID #1:</strong> García Pérez familia —
                                <i>Calle Mayor 45, 2ºB (Madrid)</i>
                            </span>
                            <div>
                                <span class="badge bg-danger me-3 badge-estado">Etenda</span>
                                <span class="text-muted me-3">
                                    Helburua: 3.500,00 €
                                    (Bildutakoa: 650,00 €)
                                </span>
                                <a href="" class="btn btn-outline-primary btn-sm me-1" title="Auzia ikusi">
                                    <i class="bi bi-eye"> Ekarpenak ikusi</i>
                                </a>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div-->
    </div>
</body>
</html>