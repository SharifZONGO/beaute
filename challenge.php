<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Challenge </title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/challenge.css">
</head>
<body>
    <!-- Header -->
    <?php include("entete.php") ?>
<div class="app-wrapper">
    <header class="main-header">
        <div class="logo">
            <h1>Challenge<span>Hub</span></h1>
        </div>
       
    </header>


    <div class="dashboard">
        <!-- Sidebar avec toutes les pages demandées -->
        <aside class="sidebar">
            <h3><i class="fas fa-book-open"></i> PAGES</h3>
            <ul class="pages-list">
                <li><a class="page-nav-btn" href="#liste"><i class="fas fa-list"></i> Liste des challenges</a></li>
                <li><a class="page-nav-btn" href="#detail"><i class="fas fa-info-circle"></i> Page d’un challenge</a></li>
                <li><a class="page-nav-btn" href="#affichage"><i class="fas fa-eye"></i> Affichage des défis</a></li>
                <li><a class="page-nav-btn" href="#filtres"><i class="fas fa-sliders-h"></i> Filtres</a></li>
                <li><a class="page-nav-btn" href="#soumission"><i class="fas fa-paper-plane"></i> Soumission de réponse</a></li>
                <li><a class="page-nav-btn" href="#upload"><i class="fas fa-upload"></i> Upload de fichiers</a></li>
            </ul>
            
            <div class="filters-section" id="filtersWidget">
                <h3><i class="fas fa-filter"></i> FILTRES</h3>
                <div class="filter-group">
                    <label>Catégorie</label>
                    <select id="filterCategory">
                        <option value="all">Toutes</option>
                        <option value="Web">Web</option>
                        <option value="Cryptographie">Cryptographie</option>
                        <option value="Forensic">Forensic</option>
                        <option value="Pwn">Pwn</option>
                        <option value="Reverse">Reverse</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Difficulté</label>
                    <select id="filterDifficulty">
                        <option value="all">Toutes</option>
                        <option value="Facile">Facile</option>
                        <option value="Moyen">Moyen</option>
                        <option value="Difficile">Difficile</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Statut</label>
                    <select id="filterStatus">
                        <option value="all">Tous</option>
                        <option value="Non résolu">Non résolu</option>
                        <option value="Résolu">Résolu</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>🔍 Recherche</label>
                    <input type="text" id="searchChallenge" placeholder="Nom du défi...">
                </div>
                <button id="resetFiltersBtn" class="reset-filters"><i class="fas fa-undo-alt"></i> Réinitialiser</button>
            </div>
        </aside>

        <main class="main-content">
            <section id="liste">
                <div class="challenges-header">
                    <h2><i class="fas fa-tasks"></i> Liste des challenges</h2>
                    <span class="badge-count">6 défi(s) trouvés</span>
                </div>
                <div class="cards-grid">
                    <div class="challenge-card">
                        <div class="card-header">
                            <span class="difficulty-badge medium">Moyen</span>
                            <span class="points"><i class="fas fa-star"></i> 350 pts</span>
                        </div>
                        <div class="card-title">Injection SQL - Portail</div>
                        <div class="card-meta"><i class="fas fa-tag"></i> Web · <i class="far fa-clock"></i> Non résolu</div>
                        <div class="card-footer">
                            <span class="status-text"><i class="fas fa-hourglass-half"></i> Non résolu</span>
                        </div>
                    </div>
                    <div class="challenge-card">
                        <div class="card-header">
                            <span class="difficulty-badge hard">Difficile</span>
                            <span class="points"><i class="fas fa-star"></i> 550 pts</span>
                        </div>
                        <div class="card-title">RSA Factoring</div>
                        <div class="card-meta"><i class="fas fa-tag"></i> Cryptographie · <i class="far fa-clock"></i> Non résolu</div>
                        <div class="card-footer">
                            <span class="status-text"><i class="fas fa-hourglass-half"></i> Non résolu</span>
                        </div>
                    </div>
                    <div class="challenge-card">
                        <div class="card-header">
                            <span class="difficulty-badge hard">Difficile</span>
                            <span class="points"><i class="fas fa-star"></i> 600 pts</span>
                        </div>
                        <div class="card-title">Buffer Overflow 101</div>
                        <div class="card-meta"><i class="fas fa-tag"></i> Pwn · <i class="far fa-clock"></i> Résolu</div>
                        <div class="card-footer">
                            <span class="status-text"><i class="fas fa-check-circle"></i> Résolu</span>
                        </div>
                    </div>
                    <div class="challenge-card">
                        <div class="card-header">
                            <span class="difficulty-badge easy">Facile</span>
                            <span class="points"><i class="fas fa-star"></i> 150 pts</span>
                        </div>
                        <div class="card-title">Stegano - Caché dans les pixels</div>
                        <div class="card-meta"><i class="fas fa-tag"></i> Forensic · <i class="far fa-clock"></i> Non résolu</div>
                        <div class="card-footer">
                            <span class="status-text"><i class="fas fa-hourglass-half"></i> Non résolu</span>
                        </div>
                    </div>
                    <div class="challenge-card">
                        <div class="card-header">
                            <span class="difficulty-badge medium">Moyen</span>
                            <span class="points"><i class="fas fa-star"></i> 320 pts</span>
                        </div>
                        <div class="card-title">XSS Stored</div>
                        <div class="card-meta"><i class="fas fa-tag"></i> Web · <i class="far fa-clock"></i> Non résolu</div>
                        <div class="card-footer">
                            <span class="status-text"><i class="fas fa-hourglass-half"></i> Non résolu</span>
                        </div>
                    </div>
                    <div class="challenge-card">
                        <div class="card-header">
                            <span class="difficulty-badge medium">Moyen</span>
                            <span class="points"><i class="fas fa-star"></i> 400 pts</span>
                        </div>
                        <div class="card-title">Reverse Engineering - Crackme</div>
                        <div class="card-meta"><i class="fas fa-tag"></i> Reverse · <i class="far fa-clock"></i> Résolu</div>
                        <div class="card-footer">
                            <span class="status-text"><i class="fas fa-check-circle"></i> Résolu</span>
                        </div>
                    </div>
                </div>
            </section>

            <section id="detail">
                <div class="detail-container">
                    <div class="detail-header">📌 Injection SQL - Portail</div>
                    <div class="detail-meta-row">
                        <span class="difficulty-badge medium">Moyen</span>
                        <span><i class="fas fa-coins"></i> 350 points</span>
                        <span><i class="fas fa-folder"></i> Web</span>
                        <span><i class="fas fa-flag-checkered"></i> Non résolu</span>
                    </div>
                    <p><strong>📖 Description :</strong> Contournez les mécanismes de sécurité et récupérez la base.</p>
                    <div class="rules-box"><strong>📜 Règles :</strong> Interdiction d'outils automatisés, flag au format FLAG{...}.</div>
                    <div class="rules-box"><strong>🎁 Récompenses :</strong> 350 pts + badge Web Hunter</div>
                    
                    <div class="file-upload-area">
                        <i class="fas fa-cloud-upload-alt fa-2x"></i>
                        <p>Téléchargez un fichier pour ce défi.</p>
                        <input type="file" style="margin:0.6rem 0;">
                        <button type="button" class="btn-detail" style="background:#4b5563;">Uploader le fichier</button>
                        <p class="note">Upload visuel seulement, sans backend.</p>
                    </div>
                </div>
            </section>

            <section id="affichage">
                <div class="detail-container">
                    <div class="detail-header">👀 Affichage des défis</div>
                    <p>Voici l'apparence des défis tels qu'ils sont présentés dans la liste.</p>
                    <div class="cards-grid" style="margin-top:1.5rem;">
                        <div class="challenge-card">
                            <div class="card-header">
                                <span class="difficulty-badge easy">Facile</span>
                                <span class="points"><i class="fas fa-star"></i> 150 pts</span>
                            </div>
                            <div class="card-title">Stegano - Caché dans les pixels</div>
                            <div class="card-meta"><i class="fas fa-tag"></i> Forensic · <i class="far fa-clock"></i> Non résolu</div>
                        </div>
                        <div class="challenge-card">
                            <div class="card-header">
                                <span class="difficulty-badge medium">Moyen</span>
                                <span class="points"><i class="fas fa-star"></i> 320 pts</span>
                            </div>
                            <div class="card-title">XSS Stored</div>
                            <div class="card-meta"><i class="fas fa-tag"></i> Web · <i class="far fa-clock"></i> Non résolu</div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="filtres">
                <div class="detail-container">
                    <div class="detail-header">🔎 Filtres</div>
                    <p>Utilisez les options à gauche pour trier les défis selon la catégorie, la difficulté ou le statut.</p>
                    <div class="rules-box">
                        <strong>Exemple de filtres :</strong>
                        <ul style="margin-top:0.6rem;">
                            <li>Catégorie : Web, Cryptographie, Forensic, Pwn, Reverse</li>
                            <li>Difficulté : Facile, Moyen, Difficile</li>
                            <li>Statut : Non résolu, Résolu</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="soumission">
                <div class="detail-container">
                    <div class="detail-header">📩 Soumission de réponse</div>
                    <p>Soumettez votre flag ou réponse pour un défi.</p>
                    <textarea rows="3" placeholder="Votre flag ou réponse..."></textarea>
                    <button type="button" class="btn-detail" style="margin-top:0.8rem;">Soumettre</button>
                    <p class="note">Bouton statique : aucun traitement côté client sans JavaScript.</p>
                </div>
            </section>

            <section id="upload">
                <div class="detail-container">
                    <div class="detail-header">📁 Upload de fichiers</div>
                    <p>Téléversez un fichier pour un défi (exemple visuel).</p>
                    <div class="file-upload-area" style="margin-top:1rem;">
                        <input type="file">
                        <button type="button" class="btn-detail" style="margin-top:1rem;">Téléverser</button>
                        <p class="note">Upload visuel uniquement.</p>
                    </div>
                </div>
            </section>
        </main>
    </div>

<!-- Footer -->
<?php include("footer.php") ?>

</body>
</html>