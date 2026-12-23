/* =====================================================================
   LTJ Construction – Website content data (bilingual)
   Each text field is { en: "...", ta: "..." }.
   Images marked "sample" are stock placeholders – replace them with
   real LTJ Construction photographs (put files in assets/images/).
   ===================================================================== */
(function () {
  const u = (id, w) => `https://images.unsplash.com/photo-${id}?auto=format&fit=crop&w=${w || 1000}&q=70`;
  window.LTJ_IMG = {
    hero: u("1600585154340-be6161a56a0c", 1920),
    house: u("1600596542815-ffad4c1539a9"),
    villa: u("1613490493576-7fde63acd811"),
    luxury: u("1512917774080-9991f1c4c750"),
    modern: u("1580587771525-78b9dba3b914"),
    site: u("1541888946425-d81bb19240f5"),
    workers: u("1504307651254-35680f356dfd"),
    plans: u("1503387762-592deb58ef4e"),
    commercial: u("1486406146926-c627a92ad1ab"),
    apartment: u("1545324418-cc1a3fa10c00"),
    interior: u("1600607687939-ce8a6c25118c"),
    renovation: u("1581858726788-75bc0f6a952d"),
    duplex: u("1564013799919-ab600027ffc6"),
    structure: u("1621905251189-08b45d6a269e")
  };
  const I = window.LTJ_IMG;

  /* ---------------- Services ---------------- */
  window.LTJ_SERVICES = [
    { id: "individual-house", icon: "fa-house", img: I.house,
      title: { en: "Individual House Construction", ta: "தனி வீடு கட்டுமானம்" },
      desc: { en: "Complete construction of independent homes designed around your family, plot and budget – from soil test to key handover.",
              ta: "உங்கள் குடும்பம், மனை மற்றும் பட்ஜெட்டுக்கு ஏற்ப தனி வீடுகளை மண் பரிசோதனை முதல் சாவி ஒப்படைப்பு வரை முழுமையாக கட்டித் தருகிறோம்." },
      benefits: { en: ["Vastu-friendly planning on request", "Transparent stage-wise billing", "Single point of contact"],
                  ta: ["தேவைப்பட்டால் வாஸ்து அடிப்படையிலான திட்டமிடல்", "நிலைவாரியான வெளிப்படையான கட்டணம்", "ஒரே தொடர்பு நபர்"] },
      details: { en: "Includes planning, approvals support, structure, finishing, electrical, plumbing and painting.",
                 ta: "திட்டமிடல், அனுமதி பெற உதவி, கட்டமைப்பு, முடித்தல், மின், குழாய் மற்றும் வண்ணப் பணிகள் அடங்கும்." } },
    { id: "residential", icon: "fa-building", img: I.modern,
      title: { en: "Residential Building Construction", ta: "குடியிருப்பு கட்டிட கட்டுமானம்" },
      desc: { en: "Multi-unit and rental residential buildings engineered for durability, ventilation and low maintenance.",
              ta: "நீடித்த உழைப்பு, காற்றோட்டம் மற்றும் குறைந்த பராமரிப்புக்காக வடிவமைக்கப்பட்ட பல அலகு மற்றும் வாடகை குடியிருப்பு கட்டிடங்கள்." },
      benefits: { en: ["Optimised floor plans", "Quality-checked materials", "Planned schedule"],
                  ta: ["சிறந்த தள வடிவமைப்பு", "தரம் சரிபார்க்கப்பட்ட பொருட்கள்", "திட்டமிட்ட கால அட்டவணை"] },
      details: { en: "Suitable for portion houses, rental units and family residences with multiple floors.",
                 ta: "போர்ஷன் வீடுகள், வாடகை அலகுகள் மற்றும் பல தளங்கள் கொண்ட குடும்ப இல்லங்களுக்கு ஏற்றது." } },
    { id: "commercial", icon: "fa-city", img: I.commercial,
      title: { en: "Commercial Building Construction", ta: "வணிகக் கட்டிட கட்டுமானம்" },
      desc: { en: "Shops, offices, showrooms and mixed-use buildings built for heavy use, safety and long service life.",
              ta: "கடைகள், அலுவலகங்கள், ஷோரூம்கள் மற்றும் கலப்பு பயன்பாட்டு கட்டிடங்களை பாதுகாப்பாகவும் நீண்ட காலம் உழைக்கும் வகையிலும் கட்டுகிறோம்." },
      benefits: { en: ["Wide-span structural design", "Fire & safety provisions", "Business-friendly timelines"],
                  ta: ["அகலமான கட்டமைப்பு வடிவமைப்பு", "தீ மற்றும் பாதுகாப்பு ஏற்பாடுகள்", "வணிகத்துக்கு ஏற்ற கால அட்டவணை"] },
      details: { en: "Structural design coordinated with frontage, parking and utility requirements.",
                 ta: "முகப்பு, வாகன நிறுத்தம் மற்றும் பயன்பாட்டுத் தேவைகளுடன் ஒருங்கிணைந்த கட்டமைப்பு வடிவமைப்பு." } },
    { id: "villa", icon: "fa-gem", img: I.villa,
      title: { en: "Villa Construction", ta: "வில்லா கட்டுமானம்" },
      desc: { en: "Premium villas with elegant elevations, open living spaces and refined finishing details.",
              ta: "நேர்த்தியான முகப்பு, திறந்த வாழ்விடம் மற்றும் சிறந்த முடித்தல் வேலைப்பாடுகளுடன் கூடிய பிரீமியம் வில்லாக்கள்." },
      benefits: { en: ["Custom architectural elevation", "Premium material options", "Landscape-ready planning"],
                  ta: ["தனிப்பயன் கட்டிடக்கலை முகப்பு", "பிரீமியம் பொருள் தேர்வுகள்", "தோட்ட அமைப்புக்கு ஏற்ற திட்டம்"] },
      details: { en: "Ideal for gated plots and large sites; includes compound wall and outdoor works on request.",
                 ta: "பெரிய மனைகளுக்கு ஏற்றது; தேவைப்பட்டால் சுற்றுச்சுவர் மற்றும் வெளிப்புற பணிகளும் செய்யப்படும்." } },
    { id: "duplex", icon: "fa-layer-group", img: I.duplex,
      title: { en: "Duplex House Construction", ta: "டூப்ளெக்ஸ் வீடு கட்டுமானம்" },
      desc: { en: "Two-level homes with smart staircase placement, double-height spaces and private bedroom floors.",
              ta: "சிறந்த படிக்கட்டு அமைப்பு, இரட்டை உயர இடங்கள் மற்றும் தனியுரிமை கொண்ட படுக்கையறை தளத்துடன் இரண்டு நிலை வீடுகள்." },
      benefits: { en: ["Efficient use of small plots", "Better privacy zoning", "Modern elevations"],
                  ta: ["சிறிய மனையின் சிறந்த பயன்பாடு", "சிறந்த தனியுரிமை பிரிவு", "நவீன முகப்புகள்"] },
      details: { en: "Planned for natural light and cross-ventilation suited to Tamil Nadu's climate.",
                 ta: "தமிழ்நாட்டின் தட்பவெப்பத்திற்கு ஏற்ற இயற்கை ஒளி மற்றும் காற்றோட்டத்துடன் திட்டமிடப்படுகிறது." } },
    { id: "apartment", icon: "fa-hotel", img: I.apartment,
      title: { en: "Apartment Construction", ta: "அடுக்குமாடி கட்டுமானம்" },
      desc: { en: "Apartment blocks executed with structural precision, common-area planning and coordinated services.",
              ta: "துல்லியமான கட்டமைப்பு, பொது இட திட்டமிடல் மற்றும் ஒருங்கிணைந்த சேவைகளுடன் அடுக்குமாடி கட்டிடங்கள்." },
      benefits: { en: ["Engineered RCC frame", "Lift & utility planning", "Joint-venture friendly"],
                  ta: ["பொறியியல் RCC கட்டமைப்பு", "லிஃப்ட் மற்றும் பயன்பாட்டு திட்டமிடல்", "கூட்டு முயற்சிக்கு ஏற்றது"] },
      details: { en: "Suitable for landowners and developers planning multi-storey housing.",
                 ta: "பல மாடி குடியிருப்பு திட்டமிடும் நில உரிமையாளர்கள் மற்றும் மேம்பாட்டாளர்களுக்கு ஏற்றது." } },
    { id: "renovation", icon: "fa-screwdriver-wrench", img: I.renovation,
      title: { en: "Building Renovation", ta: "கட்டிட புதுப்பித்தல்" },
      desc: { en: "Repairs, extensions, waterproofing and complete makeovers that give older buildings a new life.",
              ta: "பழைய கட்டிடங்களுக்கு புதுவாழ்வு தரும் பழுதுபார்ப்பு, விரிவாக்கம், நீர்க்கசிவு தடுப்பு மற்றும் முழுமையான புதுப்பித்தல்." },
      benefits: { en: ["Structural assessment first", "Minimal disruption", "Leak & crack solutions"],
                  ta: ["முதலில் கட்டமைப்பு மதிப்பீடு", "குறைந்த இடையூறு", "கசிவு மற்றும் விரிசல் தீர்வுகள்"] },
      details: { en: "Floor additions, kitchen and bathroom remodelling, terrace waterproofing and re-plastering.",
                 ta: "கூடுதல் தளம், சமையலறை மற்றும் குளியலறை மாற்றம், மொட்டை மாடி நீர்க்கசிவு தடுப்பு மற்றும் மறு பூச்சு." } },
    { id: "interior-exterior", icon: "fa-paint-roller", img: I.interior,
      title: { en: "Interior and Exterior Works", ta: "உள் மற்றும் வெளிப்புற பணிகள்" },
      desc: { en: "False ceilings, modular kitchens, wardrobes, elevation cladding and exterior finishes that complete your home.",
              ta: "ஃபால்ஸ் சீலிங், மாடுலர் சமையலறை, அலமாரிகள், முகப்பு அலங்காரம் மற்றும் வெளிப்புற முடித்தல் பணிகள்." },
      benefits: { en: ["Coordinated with construction", "Durable finishes", "Design-to-execution"],
                  ta: ["கட்டுமானத்துடன் ஒருங்கிணைப்பு", "நீடித்த முடித்தல்", "வடிவமைப்பு முதல் செயல்படுத்தல் வரை"] },
      details: { en: "Material samples shown before work begins so you know exactly what you are getting.",
                 ta: "பணி தொடங்கும் முன் பொருள் மாதிரிகள் காண்பிக்கப்படும்." } },
    { id: "architectural-planning", icon: "fa-compass-drafting", img: I.plans,
      title: { en: "Architectural Planning", ta: "கட்டிடக்கலை திட்டமிடல்" },
      desc: { en: "Floor plans, 3D elevations and working drawings that balance beauty, function and budget.",
              ta: "அழகு, பயன்பாடு மற்றும் பட்ஜெட்டை சமநிலைப்படுத்தும் தள வரைபடங்கள், 3D முகப்புகள் மற்றும் வேலை வரைபடங்கள்." },
      benefits: { en: ["2D plans & 3D elevations", "Approval drawing support", "Vastu options"],
                  ta: ["2D வரைபடங்கள் மற்றும் 3D முகப்புகள்", "அனுமதி வரைபட உதவி", "வாஸ்து விருப்பங்கள்"] },
      details: { en: "Plans are revised with you until the layout fits your lifestyle.",
                 ta: "உங்கள் வாழ்க்கை முறைக்கு பொருந்தும் வரை வரைபடங்கள் உங்களுடன் சேர்ந்து திருத்தப்படும்." } },
    { id: "structural", icon: "fa-helmet-safety", img: I.structure,
      title: { en: "Structural Construction", ta: "கட்டமைப்பு கட்டுமானம்" },
      desc: { en: "Foundation, columns, beams and slabs executed to engineered designs with supervised concreting.",
              ta: "பொறியியல் வடிவமைப்பின்படி அடித்தளம், தூண்கள், பீம்கள் மற்றும் தளங்கள் மேற்பார்வையுடன் கான்கிரீட் செய்யப்படுகின்றன." },
      benefits: { en: ["Engineer-supervised work", "Proper curing practices", "Quality steel & cement"],
                  ta: ["பொறியாளர் மேற்பார்வை", "சரியான நீராற்றல் முறைகள்", "தரமான கம்பி மற்றும் சிமெண்ட்"] },
      details: { en: "Available as a standalone structure-only (grey structure) package.",
                 ta: "கட்டமைப்பு மட்டும் (கிரே ஸ்ட்ரக்சர்) தொகுப்பாகவும் கிடைக்கும்." } }
  ];

  /* ---------------- Projects (SAMPLES) ----------------
     Replace with real projects via Admin panel (or edit here).
     status: "completed" | "ongoing"
     category: "residential" | "commercial" | "villa" | "renovation"   */
  window.LTJ_PROJECTS = [
    { id: 1, sample: true, status: "completed", category: "residential", floors: 2, area: "2,400 sq.ft",
      name: { en: "Sample: Contemporary Family Home", ta: "மாதிரி: நவீன குடும்ப இல்லம்" },
      location: { en: "Trichy", ta: "திருச்சி" },
      type: { en: "Individual House", ta: "தனி வீடு" },
      desc: { en: "Sample placeholder project. Replace with a real LTJ Construction project and photographs.",
              ta: "இது மாதிரி திட்டம். உண்மையான LTJ கட்டுமானத் திட்டம் மற்றும் புகைப்படங்களுடன் மாற்றவும்." },
      images: [I.house, I.modern, I.interior] },
    { id: 2, sample: true, status: "ongoing", category: "villa", floors: 2, area: "3,200 sq.ft",
      name: { en: "Sample: Premium Villa", ta: "மாதிரி: பிரீமியம் வில்லா" },
      location: { en: "Trichy outskirts", ta: "திருச்சி புறநகர்" },
      type: { en: "Villa", ta: "வில்லா" },
      desc: { en: "Sample placeholder project. Replace with a real LTJ Construction project and photographs.",
              ta: "இது மாதிரி திட்டம். உண்மையான LTJ கட்டுமானத் திட்டம் மற்றும் புகைப்படங்களுடன் மாற்றவும்." },
      images: [I.villa, I.luxury] },
    { id: 3, sample: true, status: "completed", category: "commercial", floors: 3, area: "5,000 sq.ft",
      name: { en: "Sample: Commercial Complex", ta: "மாதிரி: வணிக வளாகம்" },
      location: { en: "Trichy", ta: "திருச்சி" },
      type: { en: "Commercial Building", ta: "வணிகக் கட்டிடம்" },
      desc: { en: "Sample placeholder project. Replace with a real LTJ Construction project and photographs.",
              ta: "இது மாதிரி திட்டம். உண்மையான LTJ கட்டுமானத் திட்டம் மற்றும் புகைப்படங்களுடன் மாற்றவும்." },
      images: [I.commercial, I.site] },
    { id: 4, sample: true, status: "ongoing", category: "residential", floors: 4, area: "8,000 sq.ft",
      name: { en: "Sample: Apartment Block", ta: "மாதிரி: அடுக்குமாடி குடியிருப்பு" },
      location: { en: "Trichy", ta: "திருச்சி" },
      type: { en: "Apartment", ta: "அடுக்குமாடி" },
      desc: { en: "Sample placeholder project. Replace with a real LTJ Construction project and photographs.",
              ta: "இது மாதிரி திட்டம். உண்மையான LTJ கட்டுமானத் திட்டம் மற்றும் புகைப்படங்களுடன் மாற்றவும்." },
      images: [I.apartment, I.structure, I.workers] },
    { id: 5, sample: true, status: "completed", category: "renovation", floors: 1, area: "1,200 sq.ft",
      name: { en: "Sample: Home Renovation", ta: "மாதிரி: வீடு புதுப்பித்தல்" },
      location: { en: "Trichy", ta: "திருச்சி" },
      type: { en: "Renovation", ta: "புதுப்பித்தல்" },
      desc: { en: "Sample placeholder project. Replace with a real LTJ Construction project and photographs.",
              ta: "இது மாதிரி திட்டம். உண்மையான LTJ கட்டுமானத் திட்டம் மற்றும் புகைப்படங்களுடன் மாற்றவும்." },
      images: [I.renovation, I.interior] },
    { id: 6, sample: true, status: "completed", category: "villa", floors: 2, area: "2,900 sq.ft",
      name: { en: "Sample: Duplex Villa", ta: "மாதிரி: டூப்ளெக்ஸ் வில்லா" },
      location: { en: "Trichy", ta: "திருச்சி" },
      type: { en: "Duplex Villa", ta: "டூப்ளெக்ஸ் வில்லா" },
      desc: { en: "Sample placeholder project. Replace with a real LTJ Construction project and photographs.",
              ta: "இது மாதிரி திட்டம். உண்மையான LTJ கட்டுமானத் திட்டம் மற்றும் புகைப்படங்களுடன் மாற்றவும்." },
      images: [I.duplex, I.luxury] }
  ];

  /* ---------------- Construction process ---------------- */
  window.LTJ_PROCESS = [
    ["fa-phone-volume", "Customer enquiry", "வாடிக்கையாளர் விசாரணை", "You call or fill the enquiry form.", "நீங்கள் நேரடியாக அழைக்கலாம் அல்லது விசாரணைப் படிவத்தை நிரப்பலாம்."],
    ["fa-comments", "Initial consultation", "முதல் ஆலோசனை", "We understand your needs, plot and budget.", "உங்கள் தேவை, மனை மற்றும் பட்ஜெட்டை புரிந்துகொள்கிறோம்."],
    ["fa-map-location-dot", "Site inspection", "தள ஆய்வு", "Our team visits and studies the site.", "எங்கள் குழு தளத்தை நேரில் ஆய்வு செய்கிறது."],
    ["fa-list-check", "Requirement analysis", "தேவை பகுப்பாய்வு", "Rooms, style, materials and timelines are finalised.", "அறைகள், பாணி, பொருட்கள் மற்றும் கால அளவு இறுதி செய்யப்படும்."],
    ["fa-compass-drafting", "Building planning", "கட்டிட திட்டமிடல்", "Plans and elevations are prepared and refined.", "வரைபடங்கள் மற்றும் முகப்புகள் தயாரித்து மேம்படுத்தப்படும்."],
    ["fa-calculator", "Cost estimation", "செலவு மதிப்பீடு", "A detailed, item-wise estimate is shared.", "விரிவான பொருள்வாரியான மதிப்பீடு வழங்கப்படும்."],
    ["fa-file-signature", "Quotation & agreement", "விலைப்புள்ளி & ஒப்பந்தம்", "Clear scope, specifications and payment stages.", "தெளிவான பணி வரம்பு, விவரக்குறிப்பு மற்றும் கட்டண நிலைகள்."],
    ["fa-trowel", "Foundation", "அடித்தளம்", "Excavation, footings and plinth beam.", "தோண்டுதல், அடிக்கால் மற்றும் பிளிந்த் பீம்."],
    ["fa-building", "Structural construction", "கட்டமைப்பு கட்டுமானம்", "Columns, beams and roof slabs.", "தூண்கள், பீம்கள் மற்றும் கூரை தளங்கள்."],
    ["fa-trowel-bricks", "Brickwork", "செங்கல் வேலை", "Walls, lintels and plastering.", "சுவர்கள், லிண்டல் மற்றும் பூச்சு வேலை."],
    ["fa-plug", "Electrical & plumbing", "மின் & குழாய் பணிகள்", "Concealed wiring, piping and fittings.", "மறைமுக வயரிங், குழாய்கள் மற்றும் பொருத்துதல்கள்."],
    ["fa-border-all", "Flooring & finishing", "தரை & முடித்தல்", "Tiles, granite, doors and windows.", "டைல்ஸ், கிரானைட், கதவுகள் மற்றும் ஜன்னல்கள்."],
    ["fa-paint-roller", "Painting", "வண்ணம் பூசுதல்", "Putty, primer and quality paint finish.", "புட்டி, ப்ரைமர் மற்றும் தரமான வண்ணப்பூச்சு."],
    ["fa-magnifying-glass", "Final inspection", "இறுதி ஆய்வு", "Checklist-based quality inspection with you.", "உங்களுடன் சேர்ந்து சரிபார்ப்பு பட்டியல் அடிப்படையிலான தர ஆய்வு."],
    ["fa-key", "Project handover", "திட்ட ஒப்படைப்பு", "Keys, documents and after-care guidance.", "சாவிகள், ஆவணங்கள் மற்றும் பராமரிப்பு வழிகாட்டுதல்."]
  ];

  /* ---------------- FAQs ---------------- */
  window.LTJ_FAQS = [
    { q: { en: "Which areas do you work in?", ta: "நீங்கள் எந்தெந்த பகுதிகளில் பணியாற்றுகிறீர்கள்?" },
      a: { en: "We undertake construction in Trichy (Tiruchirappalli) and surrounding areas. Contact us with your site location to confirm.", ta: "திருச்சி மற்றும் சுற்றுவட்டாரப் பகுதிகளில் கட்டுமானப் பணிகளை மேற்கொள்கிறோம். உங்கள் தள இருப்பிடத்தை தெரிவித்து உறுதி செய்துகொள்ளுங்கள்." } },
    { q: { en: "How much does it cost to build a house in Trichy?", ta: "திருச்சியில் வீடு கட்ட எவ்வளவு செலவாகும்?" },
      a: { en: "Cost depends on built-up area, design, materials, specifications and site conditions. Use our cost calculator for an indicative figure, then request a detailed quotation.", ta: "கட்டிட பரப்பு, வடிவமைப்பு, பொருட்கள், விவரக்குறிப்புகள் மற்றும் தள நிலையைப் பொறுத்து செலவு மாறும். தோராயமான தொகைக்கு எங்கள் கணக்கீட்டு கருவியைப் பயன்படுத்தி, பின்னர் விரிவான விலைப்புள்ளியைக் கேளுங்கள்." } },
    { q: { en: "Do you help with building plan approval?", ta: "கட்டிட வரைபட அனுமதி பெற உதவுவீர்களா?" },
      a: { en: "Yes. We prepare the drawings and guide you through the approval documentation required by the local authority.", ta: "ஆம். வரைபடங்களைத் தயாரித்து, உள்ளாட்சி அமைப்புக்குத் தேவையான அனுமதி ஆவணங்களில் வழிகாட்டுகிறோம்." } },
    { q: { en: "How long does it take to build a house?", ta: "ஒரு வீடு கட்ட எவ்வளவு காலம் ஆகும்?" },
      a: { en: "Timelines depend on size and specifications. A schedule is agreed before work starts and shared stage by stage.", ta: "அளவு மற்றும் விவரக்குறிப்பைப் பொறுத்து காலம் மாறும். பணி தொடங்கும் முன் கால அட்டவணை ஒப்புக்கொள்ளப்பட்டு, நிலைவாரியாக பகிரப்படும்." } },
    { q: { en: "Can I choose my own materials and brands?", ta: "நானே பொருட்கள் மற்றும் பிராண்டுகளைத் தேர்வு செய்யலாமா?" },
      a: { en: "Yes. We recommend options for each budget level and document your choices in the agreement.", ta: "ஆம். ஒவ்வொரு பட்ஜெட்டுக்கும் ஏற்ற தேர்வுகளைப் பரிந்துரைத்து, உங்கள் தேர்வுகளை ஒப்பந்தத்தில் பதிவு செய்கிறோம்." } },
    { q: { en: "How are payments structured?", ta: "கட்டணம் எவ்வாறு செலுத்தப்படும்?" },
      a: { en: "Payments are linked to clearly defined construction stages listed in the agreement.", ta: "ஒப்பந்தத்தில் குறிப்பிடப்பட்ட கட்டுமான நிலைகளுடன் இணைந்தே கட்டணங்கள் செலுத்தப்படும்." } }
  ];

  /* ---------------- Testimonials ----------------
     Only genuine customer reviews belong here. Add them in Admin → Content →
     Testimonials (with the customer's permission). Empty = honest placeholder. */
  window.LTJ_TESTIMONIALS = [];
  // Filled only from Admin (real data). Sections that use them stay hidden while empty.
  window.LTJ_STATS = [];        // {value, suffix, label:{en,ta}}
  window.LTJ_CLIENTS = [];      // {name, logo, url}
  window.LTJ_CERTS = [];        // {name:{en,ta}, issuer, image}
  window.LTJ_TEAM = [];         // {name, role:{en,ta}, photo, bio:{en,ta}}
  window.LTJ_POSTS = [];        // {title:{en,ta}, date, img, excerpt:{en,ta}, url}
  window.LTJ_BEFOREAFTER = [];  // {title:{en,ta}, before, after}
})();
