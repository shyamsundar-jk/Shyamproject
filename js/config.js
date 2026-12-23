/* =====================================================================
   LTJ Construction – Site configuration
   ---------------------------------------------------------------------
   Edit the values below to update business details across the website.
   If the PHP backend is running, values saved in the Admin panel
   (admin/) override these defaults automatically.
   ===================================================================== */
window.LTJ_CONFIG = {
  company: {
    name: "LTJ Construction",
    city: "Trichy",
    state: "Tamil Nadu",
    // TODO: confirm these contact details before going live.
    phone: "+91 98424 56789",          // shown on site & used for click-to-call
    email: "contact@ltjconstruction.com",
    address: "",                        // Full street address – leave empty until confirmed
    mapEmbedQuery: "Tiruchirappalli, Tamil Nadu", // Replace with exact business location
    hours: "Mon – Sat, 9:00 AM – 7:00 PM",
    facebook: "",                       // e.g. https://facebook.com/yourpage (hidden while empty)
    instagram: ""                       // e.g. https://instagram.com/yourpage (hidden while empty)
  },

  // Backend endpoints (PHP, XAMPP). Site still works without them.
  api: {
    enquiry: "backend/api/enquiry.php",
    publicData: "backend/api/public.php",
    newsletter: "backend/api/newsletter.php"
  },

  /* Construction cost calculator rates (₹ per sq.ft).
     Indicative only – update from Admin > Rates or here. */
  rates: {
    quality: { basic: 1900, standard: 2300, premium: 2950 },
    buildingType: {           // multiplier on base rate
      house: 1.0, duplex: 1.05, villa: 1.18, apartment: 1.08, commercial: 1.12
    },
    location: {               // multiplier on base rate
      trichyCity: 1.0, trichyOutskirts: 0.97, nearbyDistricts: 1.04
    },
    floorPremium: 0.03,       // +3% per floor above ground (structure, lifts, scaffolding)
    breakdown: {              // percentage share of total
      structure: 35, masonry: 12, electricalPlumbing: 12,
      flooring: 12, doorsWindows: 9, painting: 10, labourSupervision: 10
    }
  }
};
