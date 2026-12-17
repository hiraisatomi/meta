// お気に入りトグルと献立の再抽選（fetch + CSRF対応）
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

async function sendJson(url, method) {
    const response = await fetch(url, {
        method,
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        },
    });
    if (!response.ok) {
        throw new Error(`Request failed: ${response.status}`);
    }
    return response.json();
}

// F-07 お気に入り: ボタンの aria-pressed で状態を切り替える
document.querySelectorAll('[data-favorite]').forEach((button) => {
    button.addEventListener('click', async () => {
        const recipeId = button.dataset.favorite;
        const favorited = button.getAttribute('aria-pressed') === 'true';
        try {
            const result = await sendJson(
                `/recipes/${recipeId}/favorite`,
                favorited ? 'DELETE' : 'POST',
            );
            button.setAttribute('aria-pressed', String(result.favorited));
            button.textContent = result.favorited ? '♥ お気に入り済み' : '♡ お気に入り';
        } catch (error) {
            console.error(error);
            alert('お気に入りの更新に失敗しました');
        }
    });
});

// F-06 献立の再抽選: 直前の組み合わせを exclude_ids で除外する
const rerollButton = document.querySelector('#menu-reroll');
if (rerollButton) {
    rerollButton.addEventListener('click', async () => {
        const params = new URLSearchParams({ stage: rerollButton.dataset.stage });
        [rerollButton.dataset.stapleId, rerollButton.dataset.sideId]
            .filter(Boolean)
            .forEach((id) => params.append('exclude_ids[]', id));

        try {
            const result = await sendJson(`/menu?${params.toString()}`, 'GET');
            const render = (elementId, recipe) => {
                const element = document.querySelector(elementId);
                element.innerHTML = recipe
                    ? `<a href="/recipes/${recipe.id}">${recipe.title}</a>`
                    : 'まだ登録されていません';
            };
            render('#menu-staple', result.staple);
            render('#menu-side', result.side);
            rerollButton.dataset.stapleId = result.staple?.id ?? '';
            rerollButton.dataset.sideId = result.side?.id ?? '';
        } catch (error) {
            console.error(error);
            alert('献立の再抽選に失敗しました');
        }
    });
}
