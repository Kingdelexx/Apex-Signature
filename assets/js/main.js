/**
 * Apex Signature Trading and Supplies Ltd
 * Main Javascript File
 */

document.addEventListener('DOMContentLoaded', () => {
  // --- Mobile Menu Toggle ---
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  const menuIconOpen = document.getElementById('menu-icon-open');
  const menuIconClose = document.getElementById('menu-icon-close');

  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', () => {
      const isExpanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
      mobileMenuBtn.setAttribute('aria-expanded', !isExpanded);
      mobileMenu.classList.toggle('hidden');
      
      if (menuIconOpen && menuIconClose) {
        menuIconOpen.classList.toggle('hidden');
        menuIconClose.classList.toggle('hidden');
      }
    });
  }

  // --- Scroll Animations (Intersection Observer) ---
  const animateElements = document.querySelectorAll('.animate-on-scroll');
  
  if ('IntersectionObserver' in window && animateElements.length > 0) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate-fade-in-up');
          entry.target.classList.remove('opacity-0');
          observer.unobserve(entry.target); // Trigger once
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    });

    animateElements.forEach(el => {
      el.classList.add('opacity-0');
      observer.observe(el);
    });
  } else {
    // Fallback if IntersectionObserver not supported
    animateElements.forEach(el => el.classList.remove('opacity-0'));
  }

  // --- FAQ Accordion ---
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const header = item.querySelector('.faq-header');
    if (header) {
      header.addEventListener('click', () => {
        // Close other open FAQs
        faqItems.forEach(otherItem => {
          if (otherItem !== item && otherItem.classList.contains('active')) {
            otherItem.classList.remove('active');
          }
        });
        
        // Toggle current FAQ
        item.classList.toggle('active');
      });
    }
  });

  // --- Product Tab Filtering (products.html) ---
  const tabBtns = document.querySelectorAll('.tab-filter-btn');
  const productCards = document.querySelectorAll('.product-card');

  if (tabBtns.length > 0 && productCards.length > 0) {
    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // Toggle active button
        tabBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const category = btn.getAttribute('data-tab');

        // Filter products
        productCards.forEach(card => {
          const cardCategory = card.getAttribute('data-category');
          if (category === 'all' || cardCategory === category) {
            card.style.display = 'block';
            card.classList.add('animate-fade-in-up');
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  }

  // --- Quote Form Submission Modal & Multi-Step Wizard (contact.html / index.html / products.html / services.html) ---
  const quoteForm = document.getElementById('quote-form');
  const contactForm = document.getElementById('contact-form');
  const atmRequestForm = document.getElementById('atm-request-form');
  const itRequestForm = document.getElementById('it-request-form');
  const repairRequestForm = document.getElementById('repair-request-form');
  const successModal = document.getElementById('success-modal');
  const closeModalBtn = document.getElementById('close-modal-btn');
  const modalMessage = document.getElementById('modal-message');

  // --- Multi-Step Wizard Logic ---
  if (quoteForm) {
    let currentStep = 1;
    const stepContainers = quoteForm.querySelectorAll('.form-step');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');
    const progressBar = document.getElementById('progress-bar');
    const stepIndicators = document.querySelectorAll('.step-indicator');

    const typeAtm = document.getElementById('type-atm');
    const typeComputer = document.getElementById('type-computer');
    const typeRepair = document.getElementById('type-repair');

    const detailAtm = document.getElementById('detail-atm');
    const detailComputer = document.getElementById('detail-computer');
    const detailRepair = document.getElementById('detail-repair');
    const noSelectionPrompt = document.getElementById('no-selection-prompt');

    const updateCheckboxStyles = () => {
      [typeAtm, typeComputer, typeRepair].forEach(checkbox => {
        if (!checkbox) return;
        const label = checkbox.closest('label');
        if (label) {
          if (checkbox.checked) {
            label.classList.add('border-maroon-500', 'bg-maroon-50/20');
          } else {
            label.classList.remove('border-maroon-500', 'bg-maroon-50/20');
          }
        }
      });
    };

    const updateStep3Visibility = () => {
      if (!typeAtm || !typeComputer || !typeRepair) return;
      const atmSelected = typeAtm.checked;
      const computerSelected = typeComputer.checked;
      const repairSelected = typeRepair.checked;

      if (atmSelected) {
        detailAtm.classList.remove('hidden');
        detailAtm.querySelectorAll('input, select').forEach(el => el.setAttribute('required', ''));
      } else {
        detailAtm.classList.add('hidden');
        detailAtm.querySelectorAll('input, select').forEach(el => el.removeAttribute('required'));
      }

      if (computerSelected) {
        detailComputer.classList.remove('hidden');
        detailComputer.querySelectorAll('input, textarea').forEach(el => el.setAttribute('required', ''));
      } else {
        detailComputer.classList.add('hidden');
        detailComputer.querySelectorAll('input, textarea').forEach(el => el.removeAttribute('required'));
      }

      if (repairSelected) {
        detailRepair.classList.remove('hidden');
        detailRepair.querySelectorAll('input, textarea').forEach(el => el.setAttribute('required', ''));
      } else {
        detailRepair.classList.add('hidden');
        detailRepair.querySelectorAll('input, textarea').forEach(el => el.removeAttribute('required'));
      }

      if (atmSelected || computerSelected || repairSelected) {
        if (noSelectionPrompt) noSelectionPrompt.classList.add('hidden');
      } else {
        if (noSelectionPrompt) noSelectionPrompt.classList.remove('hidden');
      }
    };

    const validateStep = (step) => {
      let isValid = true;
      if (step === 1) {
        const inputs = document.querySelectorAll('#step-1-container input[required]');
        inputs.forEach(input => {
          if (!input.checkValidity()) {
            input.reportValidity();
            isValid = false;
          }
        });
      } else if (step === 2) {
        const checked = [typeAtm, typeComputer, typeRepair].some(cb => cb && cb.checked);
        if (!checked) {
          alert('Please select at least one request type to proceed.');
          isValid = false;
        }
      } else if (step === 3) {
        const visibleRequiredInputs = document.querySelectorAll('#step-3-container [required]');
        visibleRequiredInputs.forEach(input => {
          const parentHidden = input.closest('.hidden');
          if (!parentHidden && !input.checkValidity()) {
            input.reportValidity();
            isValid = false;
          }
        });
      }
      return isValid;
    };

    const goToStep = (step) => {
      stepContainers.forEach((container, idx) => {
        if (idx + 1 === step) {
          container.classList.remove('hidden');
        } else {
          container.classList.add('hidden');
        }
      });

      if (progressBar) {
        progressBar.style.width = `${(step / 3) * 100}%`;
      }

      stepIndicators.forEach((indicator, idx) => {
        if (idx + 1 <= step) {
          indicator.classList.add('text-maroon-600', 'font-bold');
          indicator.classList.remove('text-slate-400');
        } else {
          indicator.classList.remove('text-maroon-600', 'font-bold');
          indicator.classList.add('text-slate-400');
        }
      });

      if (step === 1) {
        if (prevBtn) prevBtn.classList.add('hidden');
        if (nextBtn) nextBtn.classList.remove('hidden');
        if (submitBtn) submitBtn.classList.add('hidden');
      } else if (step === 3) {
        if (prevBtn) prevBtn.classList.remove('hidden');
        if (nextBtn) nextBtn.classList.add('hidden');
        if (submitBtn) submitBtn.classList.remove('hidden');
      } else {
        if (prevBtn) prevBtn.classList.remove('hidden');
        if (nextBtn) nextBtn.classList.remove('hidden');
        if (submitBtn) submitBtn.classList.add('hidden');
      }

      currentStep = step;
    };

    // Listeners for Step 2 checkboxes
    [typeAtm, typeComputer, typeRepair].forEach(cb => {
      if (cb) {
        cb.addEventListener('change', () => {
          updateCheckboxStyles();
          updateStep3Visibility();
        });
      }
    });

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        if (validateStep(currentStep)) {
          goToStep(currentStep + 1);
        }
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        goToStep(currentStep - 1);
      });
    }

    // Initialize
    updateCheckboxStyles();
    updateStep3Visibility();
    goToStep(1);
  }

  // --- Form Submission Logic ---
  const handleFormSubmit = (e, type) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const name = formData.get('name') || formData.get('first-name') || 'Valued Customer';
    
    // Find active submit button
    const submitBtn = e.target.querySelector('button[type="submit"]') || document.getElementById('submit-btn');
    const originalBtnText = submitBtn ? submitBtn.innerHTML : 'Submit';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = `
        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg> Processing...
      `;
    }

    const action = e.target.action || "https://formspree.io/f/mgawqbko";
    const method = e.target.method || "POST";

    fetch(action, {
      method: method,
      body: formData,
      headers: {
        'Accept': 'application/json'
      }
    }).then(response => {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      }

      // Customize success message
      if (modalMessage) {
        if (type === 'quote') {
          modalMessage.innerHTML = `Thank you, <strong>${name}</strong>! Your multi-step quotation request has been received. Our matching specialists will analyze your hardware needs and respond with pricing details within 2 hours.`;
        } else if (type === 'atm-request') {
          const brand = formData.get('atm-brand') || 'ATM';
          const model = formData.get('atm-model') || '';
          modalMessage.innerHTML = `Thank you! Your sourcing request for <strong>${brand} ${model}</strong> parts has been received. We will check our verified stock list and get back to you shortly.`;
        } else if (type === 'it-request') {
          const brand = formData.get('it-brand') || '';
          const item = formData.get('it-item') || 'IT equipment';
          modalMessage.innerHTML = `Thank you! Your supply request for <strong>${brand} ${item}</strong> has been received. Our procurement team is on it.`;
        } else if (type === 'repair-request') {
          const brand = formData.get('repair-brand') || '';
          const model = formData.get('repair-model') || '';
          modalMessage.innerHTML = `Thank you! Your repair support request for <strong>${brand} ${model}</strong> has been logged. Our diagnostic engineers will contact you shortly to coordinate pick-up or assistance.`;
        } else {
          modalMessage.innerHTML = `Thank you for contacting us, <strong>${name}</strong>! Your message has been successfully sent. We will respond to your inquiry shortly.`;
        }
      }

      // Open Modal
      if (successModal) {
        successModal.classList.remove('hidden');
        successModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
      }

      // Reset form
      e.target.reset();
      if (type === 'quote') {
        const resetCheckboxStyles = () => {
          const typeAtm = document.getElementById('type-atm');
          const typeComputer = document.getElementById('type-computer');
          const typeRepair = document.getElementById('type-repair');
          [typeAtm, typeComputer, typeRepair].forEach(checkbox => {
            if (!checkbox) return;
            const label = checkbox.closest('label');
            if (label) {
              label.classList.remove('border-maroon-500', 'bg-maroon-50/20');
            }
          });
        };
        resetCheckboxStyles();
        const detailAtm = document.getElementById('detail-atm');
        const detailComputer = document.getElementById('detail-computer');
        const detailRepair = document.getElementById('detail-repair');
        const noSelectionPrompt = document.getElementById('no-selection-prompt');
        if (detailAtm) detailAtm.classList.add('hidden');
        if (detailComputer) detailComputer.classList.add('hidden');
        if (detailRepair) detailRepair.classList.add('hidden');
        if (noSelectionPrompt) noSelectionPrompt.classList.remove('hidden');
        
        // Go back to step 1
        const stepContainers = quoteForm.querySelectorAll('.form-step');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const submitBtn = document.getElementById('submit-btn');
        const progressBar = document.getElementById('progress-bar');
        const stepIndicators = document.querySelectorAll('.step-indicator');
        
        if (stepContainers.length > 0) {
          stepContainers.forEach((container, idx) => {
            if (idx === 0) container.classList.remove('hidden');
            else container.classList.add('hidden');
          });
        }
        if (progressBar) progressBar.style.width = '33.33%';
        if (stepIndicators.length > 0) {
          stepIndicators.forEach((indicator, idx) => {
            if (idx === 0) {
              indicator.classList.add('text-maroon-600', 'font-bold');
              indicator.classList.remove('text-slate-400');
            } else {
              indicator.classList.remove('text-maroon-600', 'font-bold');
              indicator.classList.add('text-slate-400');
            }
          });
        }
        if (prevBtn) prevBtn.classList.add('hidden');
        if (nextBtn) nextBtn.classList.remove('hidden');
        if (submitBtn) submitBtn.classList.add('hidden');
      }
    }).catch(err => {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      }
      alert('Submission failed. Please try again.');
    });
  };

  if (quoteForm) {
    quoteForm.addEventListener('submit', (e) => handleFormSubmit(e, 'quote'));
  }
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => handleFormSubmit(e, 'contact'));
  }
  if (atmRequestForm) {
    atmRequestForm.addEventListener('submit', (e) => handleFormSubmit(e, 'atm-request'));
  }
  if (itRequestForm) {
    itRequestForm.addEventListener('submit', (e) => handleFormSubmit(e, 'it-request'));
  }
  if (repairRequestForm) {
    repairRequestForm.addEventListener('submit', (e) => handleFormSubmit(e, 'repair-request'));
  }

  if (closeModalBtn && successModal) {
    closeModalBtn.addEventListener('click', () => {
      successModal.classList.add('hidden');
      successModal.classList.remove('flex');
      document.body.style.overflow = '';
    });
  }

  if (successModal) {
    successModal.addEventListener('click', (e) => {
      if (e.target === successModal) {
        successModal.classList.add('hidden');
        successModal.classList.remove('flex');
        document.body.style.overflow = '';
      }
    });
  }
});
