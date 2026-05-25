<?php
session_start();

// Session-Statistik zurücksetzen, wenn der Reset-Link geklickt wurde.

if (isset($_GET["resetProfileStats"])) {
    unset($_SESSION["profile_stats"]);
    header("Location: index.php");
    exit;
}

// Profilbild-Randomizer und Header einbinden.
include "includes/profile-randomizer.php";
include "includes/header.php";
?>

<!-- Persönlicher Startbereich mit Text und zufälligem Profilbild -->
<section class="intro">
    <h2>About Me</h2>

    <div class="intro-box">
        <div class="intro-text">
            <p>
                Hello, my name is Phillipp Schlichting. I am interested in web development,
                media design, sim racing and funny digital projects.
            </p>

            <p>
                My main interests are simple and funny websites, media design and
                video editing.
            </p>
        </div>

        <div class="profile-area">
            <?php if ($selectedProfile !== null): ?>
                <?php if ($selectedProfile["rarity"] === "legendary"): ?>
                    <div class="legendary-banner">
                        Legendary Profile Picture!
                    </div>
                <?php endif; ?>

                <div class="profile-random-wrapper">
                    <!-- Ausklappbares Panel mit Drop-Chancen -->
                    <div id="profileChancesPanel" class="profile-info-panel" hidden>
                        <h3>Drop Chances</h3>
                        <ul class="chance-list">
                            <?php foreach ($rarityDisplayChances as $rarityKey => $chance): ?>
                                <li class="chance-<?php echo htmlspecialchars($rarityKey); ?>">
                                    <span><?php echo htmlspecialchars($rarityLabels[$rarityKey] ?? ucfirst($rarityKey)); ?></span>
                                    <strong><?php echo htmlspecialchars((string) $chance); ?>%</strong>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Ausklappbares Panel mit Session-Statistik -->
                    <div id="profileStatsPanel" class="profile-info-panel" hidden>
                        <h3>Session Stats</h3>
                        <p class="total-rolls">
                            Rolls: <strong><?php echo htmlspecialchars((string) ($_SESSION["profile_stats"]["total"] ?? 0)); ?></strong>
                        </p>
                        <ul class="chance-list">
                            <li class="chance-common">
                                <span>Common</span>
                                <strong><?php echo htmlspecialchars((string) ($_SESSION["profile_stats"]["common"] ?? 0)); ?></strong>
                            </li>
                            <li class="chance-rare">
                                <span>Rare</span>
                                <strong><?php echo htmlspecialchars((string) ($_SESSION["profile_stats"]["rare"] ?? 0)); ?></strong>
                            </li>
                            <li class="chance-epic">
                                <span>Epic</span>
                                <strong><?php echo htmlspecialchars((string) ($_SESSION["profile_stats"]["epic"] ?? 0)); ?></strong>
                            </li>
                            <li class="chance-legendary">
                                <span>Legendary</span>
                                <strong><?php echo htmlspecialchars((string) ($_SESSION["profile_stats"]["legendary"] ?? 0)); ?></strong>
                            </li>
                        </ul>
                        <a class="reset-stats-link" href="index.php?resetProfileStats=1">Reset Stats</a>
                    </div>

                    <!-- Profilbild mit seitlichen Buttons für Chancen und Statistik -->
                    <div class="profile-frame">
                        <button
                            class="profile-side-tab profile-side-tab-chances"
                            type="button"
                            data-profile-panel="chances"
                            aria-controls="profileChancesPanel"
                            aria-expanded="false"
                            title="Show drop chances"
                        >%</button>

                        <button
                            class="profile-side-tab profile-side-tab-stats"
                            type="button"
                            data-profile-panel="stats"
                            aria-controls="profileStatsPanel"
                            aria-expanded="false"
                            title="Show session stats"
                        >★</button>

                        <img
                            class="profile-image profile-<?php echo htmlspecialchars($selectedProfile["rarity"]); ?>"
                            src="assets/img/<?php echo htmlspecialchars($selectedProfile["file"]); ?>"
                            alt="Random profile image of Phillipp Schlichting"
                        >
                    </div>
                </div>

                <!-- Anzeige der gezogenen Seltenheit und Reroll-Button -->
                <div class="profile-controls">
                    <p class="profile-rarity profile-rarity-<?php echo htmlspecialchars($selectedProfile["rarity"]); ?>">
                        <?php echo htmlspecialchars($selectedProfile["label"]); ?>
                        <span>
                            Drop Chance: <?php echo htmlspecialchars((string) $selectedProfile["chance"]); ?>%
                        </span>
                    </p>

                    <button id="rerollButton" class="reroll-button" type="button" disabled>
                        Reroll available in 5s
                    </button>
                </div>
            <?php else: ?>
                <div class="profile-placeholder">No profile image found</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Übersicht der persönlichen Fähigkeiten -->
<section>
    <h2>Skills</h2>

    <ul>
        <li>None</li>
        <li>Media Design and Digital Content</li>
        <li>Video Editing</li>
        <li>Sim Racing Projects and Livery Design</li>
    </ul>
</section>

<!-- Themenbereiche der Portfolio-Website -->
<section>
    <h2>Selected Topics</h2>

    <article class="project-card">
        <h3>Programming</h3>
        <p>
            I have created simple websites with a focus on clear structure, functionality and usability.
            My biggest programming project so far is G7Overlay. 
        </p>
        <p>
            More information can be found in my Projects.
        </p>
    </article>

    <article class="project-card">
        <h3>Media Design</h3>
        <p>
            I enjoy working on visual content such as graphics, racing liveries and video projects.
        </p>
        <p>
            More examples of my design work can be found in my Projects.
        </p>
    </article>

    <article class="project-card">
    <h3>Racing</h3>
        <p>
            I am currently retired from active league racing, but I have achieved near alien-level lap times
            and have won several league championships and special events in sim racing.
        </p>
        <p>
            More information can be found in my Projects.
        </p>
    </article>
</section>

<script src="assets/js/profile-reroll.js"></script>

<?php include "includes/footer.php"; ?>
