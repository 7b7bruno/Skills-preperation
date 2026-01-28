import { useState, useRef } from 'react';
import { router } from '@inertiajs/react';

const BOUNDS = { north: 58.11, south: 55.671, west: 20.572, east: 28.246 };

export default function Round({ game_id, round_number, total_rounds, location_image, location_name }) {
    const [guess, setGuess] = useState(null);
    const imgRef = useRef(null);

    function handleMapClick(e) {
        const rect = imgRef.current.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width;
        const y = (e.clientY - rect.top) / rect.height;
        const lon = BOUNDS.west + x * (BOUNDS.east - BOUNDS.west);
        const lat = BOUNDS.north - y * (BOUNDS.north - BOUNDS.south);
        setGuess({ lat, lon, xPct: x * 100, yPct: y * 100 });
    }

    function handleSubmit() {
        if (!guess) return;
        router.post(`/game/${game_id}/round/${round_number}`, {
            lat: guess.lat,
            lon: guess.lon,
        });
    }

    return (
        <div className="h-screen flex flex-col">
            <div className="bg-white px-4 py-2 flex items-center justify-between shadow">
                <span className="font-bold">Round {round_number} / {total_rounds}</span>
                <span className="text-gray-600">{location_name}</span>
            </div>
            <div className="flex-1 flex">
                <div className="w-1/2 bg-black flex items-center justify-center">
                    <img
                        src={location_image}
                        alt="Location"
                        className="max-w-full max-h-full object-contain"
                    />
                </div>
                <div className="w-1/2 flex flex-col bg-gray-50">
                    <div className="flex-1 flex items-center justify-center p-4">
                        <div className="relative w-full h-full">
                            <img
                                ref={imgRef}
                                src="/images/latvia-map.png"
                                alt="Latvia Map"
                                className="w-full h-full object-fill cursor-crosshair"
                                onClick={handleMapClick}
                            />
                            {guess && (
                                <div
                                    className="absolute w-4 h-4 bg-blue-600 rounded-full border-2 border-white"
                                    style={{
                                        left: `${guess.xPct}%`,
                                        top: `${guess.yPct}%`,
                                        transform: 'translate(-50%, -50%)',
                                    }}
                                />
                            )}
                        </div>
                    </div>
                    <div className="p-4">
                        <button
                            onClick={handleSubmit}
                            disabled={!guess}
                            className="w-full bg-green-600 text-white py-3 rounded font-semibold hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed"
                        >
                            Submit Guess
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
}
