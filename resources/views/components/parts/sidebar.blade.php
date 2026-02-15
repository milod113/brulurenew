<div class="sidebar">
    <div class="p-4">
        <ul class="nav flex-column">

            <!-- Patients & Hospitalization -->
            <li class="nav-item">
                <span class="nav-link text-uppercase font-weight-bold text-secondary">Patients & Hospitalization</span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="patientsDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-user-injured"></i> Patients
                </a>
                <div class="dropdown-menu" aria-labelledby="patientsDropdown">
                    <a class="dropdown-item" href="{{ route('admin.patients.index') }}">All Patients</a>
                    <a class="dropdown-item" href="{{ route('admin.patients.create') }}">Add Patient</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="hospitalisationDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-procedures"></i> Hospitalisations
                </a>
                <div class="dropdown-menu" aria-labelledby="hospitalisationDropdown">
                    <a class="dropdown-item" href="{{ route('admin.hospitalisations.index') }}">Toutes les Hospitalisations</a>
                    <a class="dropdown-item" href="{{ route('admin.hospitalisations.create') }}">Nouvelle Hospitalisation</a>
                    <a class="dropdown-item" href="{{ route('admin.hospitalisations.histories.all') }}">Historique des Sorties</a>
                    <a class="dropdown-item" href="{{ route('admin.rendezvous.index') }}">Rendez Vous</a>

                </div>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="hospitalizationDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-procedures"></i> Hospitalisation
                </a>
                <div class="dropdown-menu" aria-labelledby="hospitalizationDropdown">
                    <a class="dropdown-item" href="{{ route('admin.hospitalisations.index') }}">Hospitalisations</a>
                    <a class="dropdown-item" href="{{ route('admin.prescriptions.index') }}">Ordonnonce</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="sallesDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-bed"></i> Salles
                </a>
                <div class="dropdown-menu" aria-labelledby="sallesDropdown">
                    <a class="dropdown-item" href="{{ route('salles.indexx') }}">Liste des Salles</a>
                    <a class="dropdown-item" href="{{ route('salles.create') }}">Ajouter une Salle</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="litsDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-bed"></i> Lits
                </a>
                <div class="dropdown-menu" aria-labelledby="litsDropdown">
                    <a class="dropdown-item" href="{{ route('lits.index') }}">Liste des Lits</a>
                    <a class="dropdown-item" href="{{ route('lits.create') }}">Ajouter un Lit</a>
                </div>
            </li>
                        <!-- Actes & Types -->
<li class="nav-item mt-3">
    <span class="nav-link text-uppercase font-weight-bold text-secondary">Actes Médicaux</span>
</li>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="actesDropdown" onclick="toggleDropdown(event)">
        <i class="fas fa-notes-medical"></i> Actes
    </a>
    <div class="dropdown-menu" aria-labelledby="actesDropdown">
        <a class="dropdown-item" href="{{ route('admin.acte-categories.index') }}">Tous categories</a>
        <a class="dropdown-item" href="{{ route('admin.acte-categories.create') }}">Ajouter un Acte</a>
    </div>
</li>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="acteTypesDropdown" onclick="toggleDropdown(event)">
        <i class="fas fa-tags"></i> Types d'actes
    </a>
    <div class="dropdown-menu" aria-labelledby="acteTypesDropdown">
        <a class="dropdown-item" href="{{ route('admin.acte-types.index') }}">Tous les Types</a>
        <a class="dropdown-item" href="{{ route('admin.acte-types.create') }}">Ajouter un Type</a>
    </div>
</li>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="acteCategoriesDropdown" onclick="toggleDropdown(event)">
        <i class="fas fa-layer-group"></i> Catégories d'actes
    </a>
    <div class="dropdown-menu" aria-labelledby="acteCategoriesDropdown">
        <a class="dropdown-item" href="{{ route('admin.acte-categories.index') }}">Toutes les Catégories</a>
        <a class="dropdown-item" href="{{ route('admin.acte-categories.create') }}">Ajouter une Catégorie</a>
    </div>
</li>
            <!-- Burns & Evaluations -->
            <li class="nav-item">
                <span class="nav-link text-uppercase font-weight-bold text-secondary">Burns & Evaluations</span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="bruluresDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-fire"></i> Brûlures
                </a>
                <div class="dropdown-menu" aria-labelledby="bruluresDropdown">
                    <a class="dropdown-item" href="{{ route('admin.brulures.index') }}">All Brûlures</a>
                    <a class="dropdown-item" href="{{ route('admin.brulures.create') }}">Add Brûlure</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="burnClassificationDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-fire"></i> Burn Classification
                </a>
                <div class="dropdown-menu" aria-labelledby="burnClassificationDropdown">
                    <a class="dropdown-item" href="{{ route('admin.classification_burn.index') }}">All Classifications</a>
                    <a class="dropdown-item" href="{{ route('admin.classification_burn.create') }}">Add Classification</a>
                </div>
            </li>

            <!-- Medical Evaluations -->
            <li class="nav-item">
                <span class="nav-link text-uppercase font-weight-bold text-secondary">Medical Evaluations</span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="evaluationInitialeDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-clipboard-list"></i> Evaluation Initiale
                </a>
                <div class="dropdown-menu" aria-labelledby="evaluationInitialeDropdown">
                    <a class="dropdown-item" href="{{ route('admin.evaluation_initiale.index') }}">All Evaluations</a>
                    <a class="dropdown-item" href="{{ route('admin.evaluation_initiale.create') }}">Add Evaluation</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="photoInitialesDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-image"></i> Photos Initiales
                </a>
                <div class="dropdown-menu" aria-labelledby="photoInitialesDropdown">
                    <a class="dropdown-item" href="{{ route('admin.photos_initiales.index') }}">All Photos</a>
                    <a class="dropdown-item" href="{{ route('admin.photos_initiales.create') }}">Add Photo</a>
                </div>
            </li>
<!-- Fonction Rénale -->
<li class="nav-item">
    <span class="nav-link text-uppercase font-weight-bold text-secondary">Fonction Rénale</span>
</li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="urecreaDropdown" onclick="toggleDropdown(event)">
        <i class="fas fa-tint"></i> Urée-Créatinine
    </a>
    <div class="dropdown-menu" aria-labelledby="urecreaDropdown">
        <a class="dropdown-item" href="#">All Urée-Créatinine</a>
        <a class="dropdown-item" href="#">Add Urée-Créatinine</a>
    </div>
</li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="creatinineDropdown" onclick="toggleDropdown(event)">
        <i class="fas fa-vial"></i> Créatinine
    </a>
    <div class="dropdown-menu" aria-labelledby="creatinineDropdown">
        <a class="dropdown-item" href="{{ route('admin.creatinine.index') }}">All Créatinine</a>
        <a class="dropdown-item" href="{{ route('admin.creatinine.create') }}">Add Créatinine</a>

    </div>
</li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="clearanceRenaleDropdown" onclick="toggleDropdown(event)">
        <i class="fas fa-filter"></i> Clairance Rénale
    </a>
    <div class="dropdown-menu" aria-labelledby="clearanceRenaleDropdown">
        <a class="dropdown-item" href="#">All Clairance Rénale</a>
        <a class="dropdown-item" href="#">Add Clairance Rénale</a>
    </div>
</li>



            <!-- Specialized Evaluations -->
            <li class="nav-item">
                <span class="nav-link text-uppercase font-weight-bold text-secondary">Specialized Evaluations</span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="evaluationRespiratoireDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-lungs"></i> Évaluation Respiratoire
                </a>
                <div class="dropdown-menu" aria-labelledby="evaluationRespiratoireDropdown">
                    <a class="dropdown-item" href="{{ route('admin.evaluation_respiratoire.index') }}">All Evaluations</a>
                    <a class="dropdown-item" href="{{ route('admin.evaluation_respiratoire.create') }}">Add Evaluation</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="glasgowScoreDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-brain"></i> Score de Glasgow
                </a>
                <div class="dropdown-menu" aria-labelledby="glasgowScoreDropdown">
                    <a class="dropdown-item" href="{{ route('admin.glasgow_score.index') }}">All Evaluations</a>
                    <a class="dropdown-item" href="{{ route('admin.glasgow_score.create') }}">Add Evaluation</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="hemodynamicDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-heartbeat"></i> Hemodynamic
                </a>
                <div class="dropdown-menu" aria-labelledby="hemodynamicDropdown">
                    <a class="dropdown-item" href="{{ route('admin.hemodynamics.index') }}">All Evaluations</a>
                    <a class="dropdown-item" href="{{ route('admin.hemodynamics.create') }}">Add Evaluation</a>
                </div>
            </li>

            <!-- Doctors & Medicine -->
            <li class="nav-item">
                <span class="nav-link text-uppercase font-weight-bold text-secondary">Doctors & Medicine</span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="doctorsDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-user-md"></i> Doctors
                </a>
                <div class="dropdown-menu" aria-labelledby="doctorsDropdown">
                    <a class="dropdown-item" href="/doctors">All Doctors</a>
                    <a class="dropdown-item" href="/doctors/add">Add Doctor</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="medicineDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-pills"></i> Medicine
                </a>
                <div class="dropdown-menu" aria-labelledby="medicineDropdown">
                    <a class="dropdown-item" href="{{ route('admin.medicaments.index') }}">Medicaments</a>
                    <a class="dropdown-item" href="{{ route('admin.familles.index') }}">Famille Medicament</a>
                </div>
            </li>

            <!-- Other Items -->
            <li class="nav-item">
                <span class="nav-link text-uppercase font-weight-bold text-secondary">Other Items</span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="otherItemsDropdown" onclick="toggleDropdown(event)">
                    <i class="fas fa-boxes"></i> Other Items
                </a>
                <div class="dropdown-menu" aria-labelledby="otherItemsDropdown">
                    <a class="dropdown-item" href="{{ route('users.create') }}">Corps</a>
                    <a class="dropdown-item" href="{{ route('admin.grades.index') }}">Grades</a>
                    <a class="dropdown-item" href="{{ route('admin.personne.index') }}">Persons</a>
                    <a class="dropdown-item" href="{{ route('admin.bilanslist.index') }}">Bilan</a>

                </div>
            </li>

        </ul>
    </div>
</div>
