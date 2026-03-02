// CEEAC-PROTO-APP - JavaScript personnalisé

$(document).ready(function() {
    // Initialisation des tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Initialisation des popovers
    $('[data-toggle="popover"]').popover();

    // Auto-hide des alerts après 5 secondes
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Confirmation pour les suppressions
    $('.confirm-delete').click(function(e) {
        e.preventDefault();
        if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
            $(this).closest('form').submit();
        }
    });

    // Chargement dynamique des sous-types
    $('#type_demande').change(function() {
        const typeDemande = $(this).val();
        const sousTypeSelect = $('#sous_type_demande');

        if (typeDemande) {
            sousTypeSelect.prop('disabled', true);
            sousTypeSelect.html('<option value="">Chargement...</option>');

            $.get('/api/demandes/sous-types', { type_demande: typeDemande })
                .done(function(data) {
                    sousTypeSelect.html('<option value="">Sélectionnez un sous-type</option>');
                    $.each(data, function(key, value) {
                        sousTypeSelect.append('<option value="' + key + '">' + value + '</option>');
                    });
                    sousTypeSelect.prop('disabled', false);
                })
                .fail(function() {
                    sousTypeSelect.html('<option value="">Erreur de chargement</option>');
                    sousTypeSelect.prop('disabled', false);
                });
        } else {
            sousTypeSelect.html('<option value="">Sélectionnez d\'abord un type</option>');
            sousTypeSelect.prop('disabled', true);
        }
    });

    // Chargement dynamique des ayants droit
    $('#fonctionnaire_id').change(function() {
        const fonctionnaireId = $(this).val();
        const ayantsDroitContainer = $('#ayants-droit-container');

        if (fonctionnaireId) {
            $.get('/api/ayants-droit', { fonctionnaire_id: fonctionnaireId })
                .done(function(data) {
                    ayantsDroitContainer.empty();
                    if (data.length > 0) {
                        $.each(data, function(index, ayant) {
                            const checkbox = `
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           id="ayant_${ayant.id}" name="ayants_droit[]"
                                           value="${ayant.id}">
                                    <label class="form-check-label" for="ayant_${ayant.id}">
                                        ${ayant.nom} ${ayant.prenom} (${ayant.lien_parente})
                                    </label>
                                </div>
                            `;
                            ayantsDroitContainer.append(checkbox);
                        });
                    } else {
                        ayantsDroitContainer.html('<p class="text-muted">Aucun ayant droit trouvé.</p>');
                    }
                })
                .fail(function() {
                    ayantsDroitContainer.html('<p class="text-danger">Erreur de chargement des ayants droit.</p>');
                });
        } else {
            ayantsDroitContainer.empty();
        }
    });

    // Gestion des documents multiples
    let documentIndex = 1;

    $('#add-document').click(function() {
        const documentTemplate = `
            <div class="document-item mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Type de document</label>
                        <input type="text" class="form-control" name="types_documents[]"
                               placeholder="Ex: Passeport, Carte d'identité...">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Fichier</label>
                        <input type="file" class="form-control" name="documents[]"
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-outline-danger btn-sm remove-document">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;

        $('#documents-container').append(documentTemplate);
        documentIndex++;
    });

    $(document).on('click', '.remove-document', function() {
        $(this).closest('.document-item').remove();
    });

    // Drag and drop pour les fichiers
    $('.drag-drop-area').on('dragover', function(e) {
        e.preventDefault();
        $(this).addClass('dragover');
    });

    $('.drag-drop-area').on('dragleave', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
    });

    $('.drag-drop-area').on('drop', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');

        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            // Traiter les fichiers déposés
            handleDroppedFiles(files);
        }
    });

    // Validation côté client
    $('form').submit(function(e) {
        let isValid = true;

        // Vérifier les champs obligatoires
        $(this).find('input[required], select[required], textarea[required]').each(function() {
            if (!$(this).val()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Vérifier les emails
        $(this).find('input[type="email"]').each(function() {
            const email = $(this).val();
            if (email && !isValidEmail(email)) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            showAlert('Veuillez corriger les erreurs dans le formulaire.', 'error');
        }
    });

    // Recherche en temps réel
    $('#search-input').on('input', debounce(function() {
        const query = $(this).val();
        if (query.length > 2) {
            performSearch(query);
        }
    }, 300));

    // Filtres avancés
    $('.filter-form').change(function() {
        $(this).submit();
    });

    // Sélection multiple
    $('#select-all').change(function() {
        $('.item-checkbox').prop('checked', this.checked);
        updateBulkActions();
    });

    $(document).on('change', '.item-checkbox', function() {
        updateBulkActions();
    });

    // Actions en lot
    $('#bulk-action-btn').click(function() {
        const selectedItems = $('.item-checkbox:checked');
        const action = $('#bulk-action-select').val();

        if (selectedItems.length === 0) {
            showAlert('Aucun élément sélectionné.', 'warning');
            return;
        }

        if (!action) {
            showAlert('Veuillez sélectionner une action.', 'warning');
            return;
        }

        if (confirm(`Êtes-vous sûr de vouloir ${action} les ${selectedItems.length} éléments sélectionnés ?`)) {
            performBulkAction(action, selectedItems);
        }
    });

    // Actualisation automatique des notifications
    setInterval(function() {
        updateNotifications();
    }, 30000); // 30 secondes

    // Marquer les notifications comme lues
    $(document).on('click', '.notification-item', function() {
        const notificationId = $(this).data('id');
        markNotificationAsRead(notificationId);
    });

    // Impression
    $('.print-btn').click(function(e) {
        e.preventDefault();
        window.print();
    });

    // Copie dans le presse-papiers
    $('.copy-btn').click(function(e) {
        e.preventDefault();
        const text = $(this).data('text');
        copyToClipboard(text);
    });

    // Sauvegarde automatique des brouillons
    let autoSaveTimer;
    $('.auto-save-form input, .auto-save-form textarea, .auto-save-form select').on('input change', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(function() {
            autoSaveDraft();
        }, 5000); // 5 secondes
    });
});

// Fonctions utilitaires
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showAlert(message, type = 'info') {
    const alertClass = type === 'error' ? 'alert-danger' : `alert-${type}`;
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    $('.alert-container').html(alertHtml);

    // Auto-hide après 5 secondes
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
}

function showLoading() {
    const loadingHtml = `
        <div class="loading-overlay">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
        </div>
    `;
    $('body').append(loadingHtml);
}

function hideLoading() {
    $('.loading-overlay').remove();
}

function handleDroppedFiles(files) {
    // Traiter les fichiers déposés
    for (let i = 0; i < files.length; i++) {
        const file = files[i];

        // Vérifier le type de fichier
        const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif',
                             'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

        if (!allowedTypes.includes(file.type)) {
            showAlert(`Le fichier ${file.name} n'est pas d'un type autorisé.`, 'error');
            continue;
        }

        // Vérifier la taille du fichier (10MB max)
        if (file.size > 10 * 1024 * 1024) {
            showAlert(`Le fichier ${file.name} est trop volumineux (10MB max).`, 'error');
            continue;
        }

        // Ajouter le fichier au formulaire
        addFileToForm(file);
    }
}

function addFileToForm(file) {
    // Logique pour ajouter le fichier au formulaire
    const fileInput = $('<input type="file" name="documents[]" style="display: none;">');
    fileInput[0].files = createFileList(file);
    $('.document-form').append(fileInput);
}

function createFileList(file) {
    const dt = new DataTransfer();
    dt.items.add(file);
    return dt.files;
}

function performSearch(query) {
    // Logique de recherche
    showLoading();

    $.get('/api/search', { q: query })
        .done(function(data) {
            displaySearchResults(data);
        })
        .fail(function() {
            showAlert('Erreur lors de la recherche.', 'error');
        })
        .always(function() {
            hideLoading();
        });
}

function displaySearchResults(results) {
    const resultsHtml = results.map(result => `
        <div class="search-result">
            <h6><a href="${result.url}">${result.title}</a></h6>
            <p>${result.description}</p>
        </div>
    `).join('');

    $('#search-results').html(resultsHtml);
}

function updateBulkActions() {
    const selectedItems = $('.item-checkbox:checked');
    const bulkActionsContainer = $('#bulk-actions');

    if (selectedItems.length > 0) {
        bulkActionsContainer.show();
        $('#selected-count').text(selectedItems.length);
    } else {
        bulkActionsContainer.hide();
    }
}

function performBulkAction(action, selectedItems) {
    const ids = selectedItems.map(function() {
        return $(this).val();
    }).get();

    showLoading();

    $.post('/api/bulk-action', {
        action: action,
        ids: ids,
        _token: $('meta[name="csrf-token"]').attr('content')
    })
    .done(function(response) {
        if (response.success) {
            showAlert(response.message, 'success');
            location.reload();
        } else {
            showAlert(response.message, 'error');
        }
    })
    .fail(function() {
        showAlert('Erreur lors de l\'exécution de l\'action.', 'error');
    })
    .always(function() {
        hideLoading();
    });
}

function updateNotifications() {
    $.get('/api/notifications/recent')
        .done(function(data) {
            updateNotificationBadge(data.count);
            updateNotificationsList(data.notifications);
        })
        .fail(function() {
            console.error('Erreur lors de la mise à jour des notifications');
        });
}

function updateNotificationBadge(count) {
    const badge = $('#notifications-count');
    if (count > 0) {
        badge.text(count).show();
    } else {
        badge.hide();
    }
}

function updateNotificationsList(notifications) {
    const notificationsList = $('#notifications-list');

    if (notifications.length === 0) {
        notificationsList.html('<li><span class="dropdown-item-text">Aucune notification</span></li>');
        return;
    }

    const notificationsHtml = notifications.map(notification => `
        <li>
            <a class="dropdown-item notification-item ${notification.lu ? '' : 'fw-bold'}"
               href="#" data-id="${notification.id}">
                <i class="${getNotificationIcon(notification.type)} me-2"></i>
                <div>
                    <div class="fw-bold">${notification.titre}</div>
                    <small class="text-muted">${notification.message}</small>
                </div>
            </a>
        </li>
    `).join('');

    notificationsList.html(notificationsHtml);
}

function getNotificationIcon(type) {
    const icons = {
        'demande_soumise': 'fas fa-paper-plane text-primary',
        'demande_validee': 'fas fa-check-circle text-success',
        'demande_rejetee': 'fas fa-times-circle text-danger',
        'document_genere': 'fas fa-file-alt text-info',
        'rappel': 'fas fa-bell text-warning',
        'systeme': 'fas fa-cog text-secondary'
    };
    return icons[type] || 'fas fa-info-circle';
}

function markNotificationAsRead(notificationId) {
    $.post(`/notifications/${notificationId}/lue`, {
        _token: $('meta[name="csrf-token"]').attr('content')
    })
    .done(function() {
        $(`.notification-item[data-id="${notificationId}"]`).removeClass('fw-bold');
        updateNotifications();
    })
    .fail(function() {
        console.error('Erreur lors du marquage de la notification comme lue');
    });
}

function copyToClipboard(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function() {
            showAlert('Copié dans le presse-papiers !', 'success');
        }).catch(function() {
            fallbackCopyTextToClipboard(text);
        });
    } else {
        fallbackCopyTextToClipboard(text);
    }
}

function fallbackCopyTextToClipboard(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    try {
        document.execCommand('copy');
        showAlert('Copié dans le presse-papiers !', 'success');
    } catch (err) {
        showAlert('Impossible de copier dans le presse-papiers.', 'error');
    }

    document.body.removeChild(textArea);
}

function autoSaveDraft() {
    const form = $('.auto-save-form');
    const formData = form.serialize();

    $.post('/api/auto-save', formData + '&_token=' + $('meta[name="csrf-token"]').attr('content'))
        .done(function(response) {
            if (response.success) {
                $('.auto-save-status').text('Brouillon sauvegardé automatiquement')
                                     .removeClass('text-danger')
                                     .addClass('text-success');
            }
        })
        .fail(function() {
            $('.auto-save-status').text('Erreur lors de la sauvegarde automatique')
                                 .removeClass('text-success')
                                 .addClass('text-danger');
        });
}

// Fonctions spécifiques aux demandes
function validateDemandeForm() {
    let isValid = true;

    // Vérifier qu'au moins un bénéficiaire est sélectionné
    const beneficiaires = $('input[name="concerne_fonctionnaire"]:checked, input[name="ayants_droit[]"]:checked');
    if (beneficiaires.length === 0) {
        showAlert('Vous devez sélectionner au moins un bénéficiaire.', 'error');
        isValid = false;
    }

    // Vérifier les détails du véhicule si nécessaire
    if ($('#type_demande').val() === 'immatriculation') {
        const champsObligatoires = ['marque', 'modele', 'annee', 'couleur'];
        champsObligatoires.forEach(function(champ) {
            if (!$(`#${champ}`).val()) {
                $(`#${champ}`).addClass('is-invalid');
                isValid = false;
            }
        });
    }

    return isValid;
}

// Fonctions spécifiques aux validations
function submitValidation(validationId, decision) {
    if (!confirm(`Êtes-vous sûr de vouloir ${decision} cette demande ?`)) {
        return;
    }

    const form = $(`#validation-form-${validationId}`);
    const formData = form.serialize();

    showLoading();

    $.post(form.attr('action'), formData)
        .done(function(response) {
            if (response.success) {
                showAlert(response.message, 'success');
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                showAlert(response.message, 'error');
            }
        })
        .fail(function() {
            showAlert('Erreur lors du traitement de la validation.', 'error');
        })
        .always(function() {
            hideLoading();
        });
}

// Fonctions d'export
function exportData(type, format) {
    const params = new URLSearchParams(window.location.search);
    params.append('format', format);

    const url = `/exports/${type}?${params.toString()}`;
    window.open(url, '_blank');
}

// Initialisation des graphiques
function initializeCharts() {
    // Graphique des demandes par type
    const typeChartCtx = document.getElementById('type-chart');
    if (typeChartCtx) {
        new Chart(typeChartCtx, {
            type: 'doughnut',
            data: window.chartData.types,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Graphique des demandes par mois
    const monthChartCtx = document.getElementById('month-chart');
    if (monthChartCtx) {
        new Chart(monthChartCtx, {
            type: 'line',
            data: window.chartData.months,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // Graphique des statistiques de validation
    const validationChartCtx = document.getElementById('validation-chart');
    if (validationChartCtx) {
        new Chart(validationChartCtx, {
            type: 'bar',
            data: window.chartData.validations,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
}

// Initialiser les graphiques au chargement de la page
$(document).ready(function() {
    if (typeof Chart !== 'undefined' && window.chartData) {
        initializeCharts();
    }
});
