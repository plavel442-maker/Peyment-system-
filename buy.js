// SAHID Domain - Gram UPI Gateway checkout (Vercel serverless function)
// Opened as: /api/buy?plan=1m   (1m, 2m, 4m, 1y)
// The API key is NOT in this file. Add it in Vercel:
//   Project > Settings > Environment Variables > Name: GRAM_API_KEY

// Prices live here on the server, so nobody can change the amount from the browser.
const PLANS = {
  '1m': { name: '1 Month', amount: 80 },
  '2m': { name: '2 Months', amount: 150 },
  '4m': { name: '4 Months', amount: 300 },
  '1y': { name: '1 Year', amount: 700 },
};

module.exports = async (req, res) => {
  const plan = PLANS[(req.query && req.query.plan) || ''];
  if (!plan) {
    res.status(400).send('Please choose a valid plan.');
    return;
  }

  const apiKey = process.env.GRAM_API_KEY;
  if (!apiKey) {
    res.status(500).send('Payment is not set up yet: GRAM_API_KEY is missing in Vercel settings.');
    return;
  }

  const url =
    'https://gateway.anujbots.in/autoqr.php?' +
    new URLSearchParams({
      api_key: apiKey,
      amount: String(plan.amount),
      note: 'SAHID Domain - ' + plan.name,
    }).toString();

  try {
    const r = await fetch(url);
    const data = await r.json();
    if (data && data.payment_url) {
      res.writeHead(302, { Location: data.payment_url });
      res.end();
      return;
    }
    console.error('Gram response:', data);
  } catch (err) {
    console.error('Gram request failed:', err);
  }

  res.status(502).send('Payment page could not be opened right now. Please try again in a minute.');
};
