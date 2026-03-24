import React from 'react';

export default function TournamentList({ tournaments }) {
    return (
        <div className="p-8 bg-gray-100 min-h-screen">
            <h1 className="text-3xl font-bold mb-6" style={{color: 'black'}}>Mạng Lưới E-sports</h1>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                {tournaments.map((tournament) => (
                    <div key={tournament.id} className="bg-white p-4 rounded-lg shadow">
                        <img 
                            src={`https://valorantnews.jp/wp-content/uploads/2025/04/VALORANT-PatchNotes10.08-1280x640.png`} 
                            alt={tournament.game.name} 
                            className="w-full h-48 object-cover rounded shadow-md" 
                        />
                        <h2 className="mt-4 text-xl font-semibold" style={{color: 'black'}}>{tournament.name}</h2>
                        <p className="text-gray-600">Game: {tournament.game.name}</p>
                        <p className="text-blue-500 font-bold mt-2">Giải thưởng: {tournament.prize_pool}</p>
                        <button className="mt-4 w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                            Đăng ký tham gia
                        </button>
                    </div>
                ))}
            </div>
        </div>
    );
}