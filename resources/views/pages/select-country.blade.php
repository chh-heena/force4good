<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select your country</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f2ec; margin: 0; display: grid; place-items: center; min-height: 100vh; }
        .card { background: #fff; border-radius: 18px; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12); max-width: 440px; width: calc(100% - 32px); padding: 32px 28px; }
        h1 { margin: 0 0 12px; font-size: 2rem; color: #1f2e4d; }
        p { color: #4a5568; line-height: 1.6; margin-bottom: 22px; }
        form { display: grid; gap: 14px; }
        label { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border: 1px solid #dfe4ef; border-radius: 12px; cursor: pointer; }
        input { accent-color: #f7941d; }
        button { margin-top: 10px; border: none; background: #f7941d; color: white; border-radius: 10px; padding: 14px 18px; font-size: 1rem; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Select your country</h1>
        <p>Choose the country relevant to your volunteering data. This selection is used to filter the website content for you.</p>

        <form method="POST" action="{{ route('region.select.store') }}">
            @csrf
            <label>
                <input type="radio" name="region" value="india" checked>
                <span>India</span>
            </label>
            <label>
                <input type="radio" name="region" value="australia">
                <span>Australia</span>
            </label>
            <button type="submit">Continue</button>
        </form>
    </div>
</body>
</html>
