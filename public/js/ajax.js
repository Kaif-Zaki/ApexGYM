/* ==========================================================================
   Apex Gym & Fitness - AJAX & SweetAlert Form Submissions (ajax.js)
   ========================================================================== */

// Helper to configure default custom SweetAlert2 dark styling parameters
const SwalCustom = typeof Swal !== 'undefined' ? Swal.mixin({
    customClass: {
        popup: 'swal2-popup-dark',
        title: 'swal2-title-dark',
        htmlContainer: 'swal2-content-dark',
        confirmButton: 'btn btn-neon-blue px-4 py-2 mx-2',
        cancelButton: 'btn btn-neon-orange px-4 py-2 mx-2'
    },
    buttonsStyling: false
}) : null;

// Show a flash alert using SweetAlert if initialized
function showAlert(title, text, icon = 'info') {
    if (SwalCustom) {
        SwalCustom.fire({
            title: title,
            text: text,
            icon: icon
        });
    } else {
        alert(text);
    }
}

document.addEventListener('DOMContentLoaded', () => {

    // 1. BMI Calculator (Public Pages)
    const bmiForm = document.getElementById('bmiForm');
    if (bmiForm) {
        bmiForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(bmiForm);

            fetch('/api/bmi/calculate', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const resultDiv = document.getElementById('bmiResultContainer');
                    if (resultDiv) {
                        resultDiv.innerHTML = `
                            <div class="card glass-panel p-4 mt-4 neon-border-blue" data-aos="fade-up">
                                <h3 class="text-center mb-3">Your Result</h3>
                                <div class="row align-items-center text-center">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <h1 class="display-3 font-weight-bold" style="color: ${data.color}">${data.bmi}</h1>
                                        <p class="text-secondary uppercase tracking-widest">BMI INDEX</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h4 class="mb-2">Classification: <span style="color: ${data.color}">${data.status}</span></h4>
                                        <p class="text-secondary text-sm">A healthy BMI range is between 18.5 and 24.9. Make sure to consult our fitness coaches for custom programs.</p>
                                    </div>
                                </div>
                                <div class="bmi-meter">
                                    <div class="bmi-pointer" id="bmiMeterPointer" style="left: 0%"></div>
                                </div>
                            </div>
                        `;

                        // Animate pointer movement based on BMI index value
                        setTimeout(() => {
                            const pointer = document.getElementById('bmiMeterPointer');
                            if (pointer) {
                                // Clamp between 15 and 35 for visual meter representation
                                let percentage = ((data.bmi - 15) / 20) * 100;
                                if (percentage < 0) percentage = 2;
                                if (percentage > 98) percentage = 98;
                                pointer.style.left = percentage + '%';
                            }
                        }, 200);
                    }
                } else {
                    showAlert('Error', data.message || 'Validation error', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error', 'Something went wrong calculating BMI. Please try again.', 'error');
            });
        });
    }

    // 2. Contact Message Form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(contactForm);

            fetch('/api/contact', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert('Success', data.message, 'success');
                    contactForm.reset();
                } else {
                    showAlert('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error', 'Failed to transmit message. Check your connection.', 'error');
            });
        });
    }

    // 3. Member Profile Editor
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(profileForm);

            fetch('/api/member/update-profile', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (SwalCustom) {
                        SwalCustom.fire({
                            title: 'Success',
                            text: data.message,
                            icon: 'success'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        alert(data.message);
                        window.location.reload();
                    }
                } else {
                    showAlert('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error', 'Unable to save profile adjustments.', 'error');
            });
        });
    }

    // 4. Member Check-in & Check-out Actions
    const checkInBtn = document.getElementById('memberCheckInBtn');
    if (checkInBtn) {
        checkInBtn.addEventListener('click', () => {
            const csrfToken = checkInBtn.dataset.csrf;
            const formData = new FormData();
            formData.append('csrf_token', csrfToken);

            fetch('/api/member/check-in', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (SwalCustom) {
                        SwalCustom.fire({
                            title: 'Welcome!',
                            text: data.message,
                            icon: 'success'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        alert(data.message);
                        window.location.reload();
                    }
                } else {
                    showAlert('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error', 'Attendance check-in failed.', 'error');
            });
        });
    }

    const checkOutBtn = document.getElementById('memberCheckOutBtn');
    if (checkOutBtn) {
        checkOutBtn.addEventListener('click', () => {
            const csrfToken = checkOutBtn.dataset.csrf;
            const formData = new FormData();
            formData.append('csrf_token', csrfToken);

            fetch('/api/member/check-out', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (SwalCustom) {
                        SwalCustom.fire({
                            title: 'Checked Out',
                            text: data.message,
                            icon: 'success'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        alert(data.message);
                        window.location.reload();
                    }
                } else {
                    showAlert('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error', 'Attendance check-out failed.', 'error');
            });
        });
    }

    // 5. BMI Log Tracker Form
    const logBmiForm = document.getElementById('logBmiForm');
    if (logBmiForm) {
        logBmiForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(logBmiForm);

            fetch('/api/member/log-bmi', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (SwalCustom) {
                        SwalCustom.fire({
                            title: 'Success',
                            text: `${data.message} Calculated BMI: ${data.bmi}`,
                            icon: 'success'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        alert(data.message);
                        window.location.reload();
                    }
                } else {
                    showAlert('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error', 'Failed to log BMI tracking values.', 'error');
            });
        });
    }

    // 6. Progress Measurements Form
    const logProgressForm = document.getElementById('logProgressForm');
    if (logProgressForm) {
        logProgressForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(logProgressForm);

            fetch('/api/member/log-progress', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (SwalCustom) {
                        SwalCustom.fire({
                            title: 'Success',
                            text: data.message,
                            icon: 'success'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        alert(data.message);
                        window.location.reload();
                    }
                } else {
                    showAlert('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error', 'Failed to save body dimensions measurements.', 'error');
            });
        });
    }

    // 7. Buy plan action trigger
    const buyPlanButtons = document.querySelectorAll('.buy-plan-btn');
    buyPlanButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const planId = btn.dataset.planId;
            const planName = btn.dataset.planName;
            const csrfToken = btn.dataset.csrf;

            if (SwalCustom) {
                SwalCustom.fire({
                    title: 'Subscribe Plan',
                    text: `Are you sure you want to subscribe to ${planName}? This will simulate checkout payment updates.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Confirm Upgrade',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        processBuyPlan(planId, csrfToken);
                    }
                });
            } else {
                if (confirm(`Do you wish to select ${planName}?`)) {
                    processBuyPlan(planId, csrfToken);
                }
            }
        });
    });

    function processBuyPlan(planId, csrfToken) {
        const formData = new FormData();
        formData.append('plan_id', planId);
        formData.append('csrf_token', csrfToken);
        formData.append('payment_method', 'Credit Card');

        fetch('/api/member/buy-plan', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (SwalCustom) {
                    SwalCustom.fire({
                        title: 'Upgraded!',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    alert(data.message);
                    window.location.reload();
                }
            } else {
                showAlert('Error', data.message, 'error');
            }
        })
        .catch(err => {
            console.error(err);
            showAlert('Error', 'Subscription update failed.', 'error');
        });
    }
});
