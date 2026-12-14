import api from './api'

export async function getWallet() {
    const response = await api.get('/api/wallet')
    return response.data
}

export async function getWalletTransactions(limit = 10, offset = 0) {
    const response = await api.get('/api/wallet/transactions', {
        params: {
            limit,
            offset,
        },
    })

    return response.data
}