export function normalizeCombatSport(value) {
  const normalized = String(value || '')
    .trim()
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '_')
    .replace(/^_+|_+$/g, '');

  if (normalized === 'box' || normalized === 'boxing') return 'boxing';
  if (normalized === 'muay_thai' || normalized === 'kickboxing') return 'muay_thai';
  if (normalized === 'mma' || normalized === 'mixed_martial_arts') return 'mma';

  return 'combat_sports';
}

export function inferSportFromCenter(center) {
  const offers = Array.isArray(center?.offers) ? center.offers : [];
  const haystack = [
    String(center?.center_name || ''),
    ...offers.map((offer) => `${offer?.title || ''} ${offer?.description || ''}`),
  ].join(' ').toLowerCase();

  if (haystack.includes('boxing')) return 'boxing';
  if (haystack.includes('muay thai') || haystack.includes('kickboxing')) return 'muay_thai';
  if (haystack.includes('mma') || haystack.includes('mixed martial arts')) return 'mma';

  return 'combat_sports';
}

function boxingDivision(weightKg) {
  if (weightKg <= 47.63) return { name: 'Minimumweight', code: 'minimumweight' };
  if (weightKg <= 48.99) return { name: 'Light Flyweight', code: 'light_flyweight' };
  if (weightKg <= 50.8) return { name: 'Flyweight', code: 'flyweight' };
  if (weightKg <= 52.16) return { name: 'Super Flyweight', code: 'super_flyweight' };
  if (weightKg <= 53.52) return { name: 'Bantamweight', code: 'bantamweight' };
  if (weightKg <= 55.34) return { name: 'Super Bantamweight', code: 'super_bantamweight' };
  if (weightKg <= 57.15) return { name: 'Featherweight', code: 'featherweight' };
  if (weightKg <= 58.97) return { name: 'Super Featherweight', code: 'super_featherweight' };
  if (weightKg <= 61.23) return { name: 'Lightweight', code: 'lightweight' };
  if (weightKg <= 63.5) return { name: 'Super Lightweight', code: 'super_lightweight' };
  if (weightKg <= 66.68) return { name: 'Welterweight', code: 'welterweight' };
  if (weightKg <= 69.85) return { name: 'Super Welterweight', code: 'super_welterweight' };
  if (weightKg <= 72.57) return { name: 'Middleweight', code: 'middleweight' };
  if (weightKg <= 76.2) return { name: 'Super Middleweight', code: 'super_middleweight' };
  if (weightKg <= 79.38) return { name: 'Light Heavyweight', code: 'light_heavyweight' };
  if (weightKg <= 90.72) return { name: 'Cruiserweight', code: 'cruiserweight' };

  return { name: 'Heavyweight', code: 'heavyweight' };
}

export function resolveWeightDivision(weightKgInput, sportInput) {
  const weightKg = Number(weightKgInput);
  const sport = normalizeCombatSport(sportInput);

  if (!Number.isFinite(weightKg) || weightKg <= 0) {
    return { sport, divisionName: null, divisionCode: null };
  }

  if (sport === 'boxing') {
    const division = boxingDivision(weightKg);
    return { sport, divisionName: division.name, divisionCode: division.code };
  }

  return { sport, divisionName: 'Open Weight', divisionCode: 'open_weight' };
}

export function combatSportLabel(sportInput) {
  const sport = normalizeCombatSport(sportInput);
  if (sport === 'boxing') return 'Boxing';
  if (sport === 'muay_thai') return 'Muay Thai / Kickboxing';
  if (sport === 'mma') return 'MMA';
  return 'Combat Sports';
}
