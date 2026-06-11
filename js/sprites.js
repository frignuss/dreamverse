/**
 * DREAMVERSE - Pixel Art Sprite System
 * High-quality hardcoded sprites for base entities
 */

// Color palette
const COLORS = {
    // Transparent
    '_': null,

    // Skin tones
    'S': '#FFD5B5', // Light skin
    's': '#D4A574', // Tan skin

    // Hair/Fur
    'H': '#4A3728', // Dark brown hair
    'h': '#8B6914', // Light brown
    'B': '#1a1a1a', // Black
    'W': '#FFFFFF', // White
    'G': '#808080', // Gray

    // Animal colors
    'M': '#8B4513', // Brown (monkey)
    'm': '#A0522D', // Light brown
    'O': '#FF8C00', // Orange
    'o': '#FFA500', // Light orange

    // Clothes
    'R': '#C41E3A', // Red
    'r': '#FF6B6B', // Light red
    'L': '#4169E1', // Blue
    'l': '#87CEEB', // Light blue
    'N': '#228B22', // Green
    'n': '#90EE90', // Light green

    // Nature
    'T': '#2D5A27', // Tree dark
    't': '#3D7A37', // Tree light
    'K': '#6B4423', // Trunk brown

    // Stone/Metal
    'X': '#696969', // Gray stone
    'x': '#A9A9A9', // Light gray

    // Fire/Effects
    'F': '#FF4500', // Fire orange
    'f': '#FFD700', // Fire yellow
    'Y': '#FFFF00', // Yellow

    // Eyes
    'E': '#000000', // Black eyes
    'e': '#FFFFFF', // White eyes

    // Water
    'A': '#1E90FF', // Water blue
    'a': '#87CEEB', // Light water
};

// Sprite definitions - Each sprite is an array of frames, each frame is array of strings
const SPRITES = {

    // =====================================================
    // HUMAN - 8x12 pixels
    // =====================================================
    human: {
        size: { w: 8, h: 12 },
        frames: {
            idle: [
                [
                    "__HHH___",
                    "_HHHHH__",
                    "_HSSSH__",
                    "__ESE___",
                    "__SSS___",
                    "__LLL___",
                    "_LLLLL__",
                    "_L_L_L__",
                    "__SSS___",
                    "__S_S___",
                    "__S_S___",
                    "__B_B___"
                ]
            ],
            walk: [
                [
                    "__HHH___",
                    "_HHHHH__",
                    "_HSSSH__",
                    "__ESE___",
                    "__SSS___",
                    "__LLL___",
                    "_LLLLL__",
                    "_L___L__",
                    "__S_S___",
                    "_S___S__",
                    "_S___S__",
                    "_B___B__"
                ],
                [
                    "__HHH___",
                    "_HHHHH__",
                    "_HSSSH__",
                    "__ESE___",
                    "__SSS___",
                    "__LLL___",
                    "_LLLLL__",
                    "_L_L_L__",
                    "__SSS___",
                    "__S_S___",
                    "__S_S___",
                    "__B_B___"
                ],
                [
                    "__HHH___",
                    "_HHHHH__",
                    "_HSSSH__",
                    "__ESE___",
                    "__SSS___",
                    "__LLL___",
                    "_LLLLL__",
                    "__L_L___",
                    "__S_S___",
                    "___S_S__",
                    "___S_S__",
                    "___B_B__"
                ],
                [
                    "__HHH___",
                    "_HHHHH__",
                    "_HSSSH__",
                    "__ESE___",
                    "__SSS___",
                    "__LLL___",
                    "_LLLLL__",
                    "_L_L_L__",
                    "__SSS___",
                    "__S_S___",
                    "__S_S___",
                    "__B_B___"
                ]
            ]
        }
    },

    // =====================================================
    // MONKEY - 10x10 pixels
    // =====================================================
    monkey: {
        size: { w: 10, h: 10 },
        frames: {
            idle: [
                [
                    "___MMM____",
                    "__MMMMM___",
                    "__MsEsM___",
                    "__MsssM___",
                    "__sMsMsM__",
                    "___MMM____",
                    "__MMMMM___",
                    "_M_MMM_M__",
                    "___M_M____",
                    "MMM___MMM_"
                ]
            ],
            walk: [
                [
                    "___MMM____",
                    "__MMMMM___",
                    "__MsEsM___",
                    "__MsssM___",
                    "__sMsMsM__",
                    "___MMM____",
                    "__MMMMM___",
                    "_M_MMM_M__",
                    "__M___M___",
                    "MMM___MMM_"
                ],
                [
                    "___MMM____",
                    "__MMMMM___",
                    "__MsEsM___",
                    "__MsssM___",
                    "__sMsMsM__",
                    "___MMM____",
                    "__MMMMM___",
                    "_M_MMM_M__",
                    "___M_M____",
                    "_MM___MM__"
                ]
            ]
        }
    },

    // =====================================================
    // WOLF - 12x8 pixels
    // =====================================================
    wolf: {
        size: { w: 12, h: 8 },
        frames: {
            idle: [
                [
                    "___GGG______",
                    "__GGxGG_____",
                    "_GGEGeGGGGG_",
                    "__GGGGGxGG__",
                    "___GGGGGG___",
                    "___G__G_____",
                    "___G__G_____",
                    "___G__G_____"
                ]
            ],
            walk: [
                [
                    "___GGG______",
                    "__GGxGG_____",
                    "_GGEGeGGGGG_",
                    "__GGGGGxGG__",
                    "___GGGGGG___",
                    "__G____G____",
                    "__G____G____",
                    "__G____G____"
                ],
                [
                    "___GGG______",
                    "__GGxGG_____",
                    "_GGEGeGGGGG_",
                    "__GGGGGxGG__",
                    "___GGGGGG___",
                    "____G__G____",
                    "____G__G____",
                    "____G__G____"
                ]
            ]
        }
    },

    // =====================================================
    // BIRD - 8x6 pixels
    // =====================================================
    bird: {
        size: { w: 8, h: 6 },
        frames: {
            idle: [
                [
                    "___LL___",
                    "__LlLL__",
                    "_LeelL__",
                    "__LLLL__",
                    "___LL___",
                    "___OO___"
                ]
            ],
            fly: [
                [
                    "L______L",
                    "_L____L_",
                    "__LeelL_",
                    "__LLLL__",
                    "___LL___",
                    "________"
                ],
                [
                    "________",
                    "__L__L__",
                    "__LeelL_",
                    "__LLLL__",
                    "___LL___",
                    "________"
                ],
                [
                    "_L____L_",
                    "__L__L__",
                    "__LeelL_",
                    "__LLLL__",
                    "___LL___",
                    "________"
                ]
            ]
        }
    },

    // =====================================================
    // FISH - 10x5 pixels
    // =====================================================
    fish: {
        size: { w: 10, h: 5 },
        frames: {
            idle: [
                [
                    "___AAAA___",
                    "_AAaAaAAA_",
                    "AAEaaaAAAA",
                    "_AAaAaAAA_",
                    "___AAAA___"
                ]
            ],
            swim: [
                [
                    "____AAAA__",
                    "__AAaAaAAA",
                    "_AAEaaaAAA",
                    "__AAaAaAAA",
                    "____AAAA__"
                ],
                [
                    "___AAAA___",
                    "_AAaAaAAA_",
                    "AAEaaaAAAA",
                    "_AAaAaAAA_",
                    "___AAAA___"
                ]
            ]
        }
    },

    // =====================================================
    // COW - 12x8 pixels
    // =====================================================
    cow: {
        size: { w: 12, h: 8 },
        frames: {
            idle: [
                [
                    "__WW__WW____",
                    "_WWWWWWW____",
                    "_WEWeWWWWWW_",
                    "__WWWWWBWW__",
                    "___WWWWWW___",
                    "___W__W_____",
                    "___W__W_____",
                    "___B__B_____"
                ]
            ]
        }
    },

    // =====================================================
    // CHICKEN - 6x6 pixels
    // =====================================================
    chicken: {
        size: { w: 6, h: 6 },
        frames: {
            idle: [
                [
                    "__RR__",
                    "_WWWW_",
                    "_WeWW_",
                    "_YWWW_",
                    "__WW__",
                    "_O__O_"
                ]
            ]
        }
    },

    // =====================================================
    // TREE - 10x14 pixels
    // =====================================================
    tree: {
        size: { w: 10, h: 14 },
        frames: {
            idle: [
                [
                    "____tt____",
                    "___tttt___",
                    "__tTtTtt__",
                    "_ttTTTTt__",
                    "_tTTTTTtt_",
                    "tTTTTTTTt_",
                    "tTTTTTTTtt",
                    "_tTTTTTTt_",
                    "__tTTTtt__",
                    "____KK____",
                    "____KK____",
                    "____KK____",
                    "____KK____",
                    "___KKKK___"
                ]
            ]
        }
    },

    // =====================================================
    // HOUSE - 14x12 pixels
    // =====================================================
    house: {
        size: { w: 14, h: 12 },
        frames: {
            idle: [
                [
                    "______RR______",
                    "_____RRRR_____",
                    "____RRRRRR____",
                    "___RRRRRRRR___",
                    "__RRRRRRRRRR__",
                    "_RRRRRRRRRRRR_",
                    "__XXXXXXXXXXXX",
                    "__XXXXXXXXXXXX",
                    "__XX__XXXX__XX",
                    "__XX__XKKX__XX",
                    "__XX__XKKX__XX",
                    "__XXXXXXXXXXXX"
                ]
            ]
        }
    },

    // =====================================================
    // METEOR - 8x8 pixels
    // =====================================================
    meteor: {
        size: { w: 8, h: 8 },
        frames: {
            idle: [
                [
                    "___XX___",
                    "__XxxX__",
                    "_XxFFxX_",
                    "_XFffFX_",
                    "_XxFFxX_",
                    "__XxxX__",
                    "___XX___",
                    "________"
                ]
            ],
            fall: [
                [
                    "___fF___",
                    "___XX___",
                    "__XxxX__",
                    "_XxFFxX_",
                    "_XFffFX_",
                    "__XxxX__",
                    "___fY___",
                    "___Yf___"
                ],
                [
                    "__Yff___",
                    "___XX___",
                    "__XxxX__",
                    "_XxFFxX_",
                    "_XFffFX_",
                    "__XxxX__",
                    "____fY__",
                    "___Yf___"
                ]
            ]
        }
    },

    // =====================================================
    // FIRE - 6x8 pixels
    // =====================================================
    fire: {
        size: { w: 6, h: 8 },
        frames: {
            idle: [
                [
                    "__Y___",
                    "_YfY__",
                    "_fFf__",
                    "YFFFf_",
                    "fFFFF_",
                    "FFFFF_",
                    "_FFF__",
                    "__R___"
                ],
                [
                    "___Y__",
                    "__Yf__",
                    "_YFfY_",
                    "_fFFF_",
                    "YFFFF_",
                    "fFFFFf",
                    "_FFFF_",
                    "__RR__"
                ],
                [
                    "_Y____",
                    "_fY___",
                    "YFfY__",
                    "fFFFY_",
                    "FFFFF_",
                    "fFFFFY",
                    "_FFFf_",
                    "__R___"
                ]
            ]
        }
    },

    // =====================================================
    // WATER/FLOOD - 8x4 pixels
    // =====================================================
    water: {
        size: { w: 8, h: 4 },
        frames: {
            idle: [
                [
                    "_aAaAaA_",
                    "AaAaAaAa",
                    "aAaAaAaA",
                    "AaAaAaAa"
                ],
                [
                    "aAaAaAa_",
                    "_AaAaAaA",
                    "AaAaAaAa",
                    "aAaAaAaA"
                ]
            ]
        }
    },

    // =====================================================
    // ROCK - 8x6 pixels
    // =====================================================
    rock: {
        size: { w: 8, h: 6 },
        frames: {
            idle: [
                [
                    "___XX___",
                    "__XxxX__",
                    "_XxXXxX_",
                    "XxXXXXxX",
                    "XXXXXXXX",
                    "_XXXXXX_"
                ]
            ]
        }
    },

    // =====================================================
    // DRAGON - 14x10 pixels
    // =====================================================
    dragon: {
        size: { w: 14, h: 10 },
        frames: {
            idle: [
                [
                    "______RR______",
                    "_____RRRR_____",
                    "____REeRRR____",
                    "___RRRRRRfRRR_",
                    "_RRRRRRRRRRRR_",
                    "RR_RRRRRRRR___",
                    "____RRRR______",
                    "____R__R______",
                    "____R__R______",
                    "____R__R______"
                ]
            ],
            fly: [
                [
                    "RR__________RR",
                    "_RR________RR_",
                    "__RRR____RRR__",
                    "____REeRRR____",
                    "___RRRRRRfRRR_",
                    "_RRRRRRRRRRRR_",
                    "____RRRRRR____",
                    "______RR______",
                    "______________",
                    "______________"
                ],
                [
                    "______________",
                    "__RR______RR__",
                    "___RRR__RRR___",
                    "____REeRRR____",
                    "___RRRRRRfRRR_",
                    "_RRRRRRRRRRRR_",
                    "____RRRRRR____",
                    "______RR______",
                    "______________",
                    "______________"
                ]
            ]
        }
    },

    // =====================================================
    // LION - 12x8 pixels
    // =====================================================
    lion: {
        size: { w: 12, h: 8 },
        frames: {
            idle: [
                [
                    "__OOOO______",
                    "_OOOOOO_____",
                    "OOOEeOOOOOO_",
                    "_OOOOOOoOO__",
                    "__OOOOOOOO__",
                    "__O__O______",
                    "__O__O______",
                    "__O__O______"
                ]
            ],
            walk: [
                [
                    "__OOOO______",
                    "_OOOOOO_____",
                    "OOOEeOOOOOO_",
                    "_OOOOOOoOO__",
                    "__OOOOOOOO__",
                    "_O____O_____",
                    "_O____O_____",
                    "_O____O_____"
                ],
                [
                    "__OOOO______",
                    "_OOOOOO_____",
                    "OOOEeOOOOOO_",
                    "_OOOOOOoOO__",
                    "__OOOOOOOO__",
                    "___O__O_____",
                    "___O__O_____",
                    "___O__O_____"
                ]
            ]
        }
    },

    // =====================================================
    // FARM - 12x8 pixels
    // =====================================================
    farm: {
        size: { w: 12, h: 8 },
        frames: {
            idle: [
                [
                    "_KKKKKKKKKK_",
                    "_K________K_",
                    "_K_NN_NN__K_",
                    "_K_NN_NN__K_",
                    "_K________K_",
                    "_K_NN_NN__K_",
                    "_K_NN_NN__K_",
                    "_KKKKKKKKKK_"
                ]
            ]
        }
    },

    // =====================================================
    // BARRACKS - 14x10 pixels
    // =====================================================
    barracks: {
        size: { w: 14, h: 10 },
        frames: {
            idle: [
                [
                    "______XX______",
                    "_____XXXX_____",
                    "____XXXXXX____",
                    "___XXXXXXXX___",
                    "__XXXXXXXXXX__",
                    "_XXXXXXXXXXXX_",
                    "__XXXX__XXXX__",
                    "__XXXX__XXXX__",
                    "__XXXX__KKKK__",
                    "__XXXXXXXXXXXX"
                ]
            ]
        }
    },

    // =====================================================
    // WALL - 8x8 pixels
    // =====================================================
    wall: {
        size: { w: 8, h: 8 },
        frames: {
            idle: [
                [
                    "XXXXXXXX",
                    "XxXXxXXx",
                    "XXXXXXXX",
                    "XXxXXxXX",
                    "XXXXXXXX",
                    "XxXXxXXx",
                    "XXXXXXXX",
                    "XXXXXXXX"
                ]
            ]
        }
    },

    // =====================================================
    // TOWER - 8x14 pixels
    // =====================================================
    tower: {
        size: { w: 8, h: 14 },
        frames: {
            idle: [
                [
                    "__XXXX__",
                    "_XXXXXX_",
                    "_X_XX_X_",
                    "_XXXXXX_",
                    "__XXXX__",
                    "__XXXX__",
                    "__XXXX__",
                    "__XXXX__",
                    "__XXXX__",
                    "__XXXX__",
                    "__XXXX__",
                    "__XXXX__",
                    "_XXXXXX_",
                    "XXXXXXXX"
                ]
            ]
        }
    },

    // =====================================================
    // SHIP - 12x8 pixels (for water)
    // =====================================================
    ship: {
        size: { w: 12, h: 8 },
        frames: {
            idle: [
                [
                    "____K_______",
                    "____K_______",
                    "___KKK______",
                    "__KKKKK_____",
                    "_KKKKKKKKKK_",
                    "KKKKKKKKKKKK",
                    "_AAAAAAAAAA_",
                    "__AAAAAAAA__"
                ]
            ]
        }
    }
};

// Get all available sprite names
function getAvailableSprites() {
    return Object.keys(SPRITES);
}

// Check if a sprite exists
function hasSprite(name) {
    return SPRITES.hasOwnProperty(name.toLowerCase());
}

// =====================================================
// SHEEP - 10x8 pixels
// =====================================================
SPRITES.sheep = {
    size: { w: 10, h: 8 },
    frames: {
        idle: [
            [
                "__WWWW____",
                "_WWWWWW___",
                "_WWeWWWWWW",
                "__WWWWWWW_",
                "___WWWWW__",
                "___W__W___",
                "___W__W___",
                "___B__B___"
            ]
        ],
        walk: [
            [
                "__WWWW____",
                "_WWWWWW___",
                "_WWeWWWWWW",
                "__WWWWWWW_",
                "___WWWWW__",
                "__W____W__",
                "__W____W__",
                "__B____B__"
            ],
            [
                "__WWWW____",
                "_WWWWWW___",
                "_WWeWWWWWW",
                "__WWWWWWW_",
                "___WWWWW__",
                "____W__W__",
                "____W__W__",
                "____B__B__"
            ]
        ]
    }
};

// =====================================================
// BEAR - 12x10 pixels
// =====================================================
SPRITES.bear = {
    size: { w: 12, h: 10 },
    frames: {
        idle: [
            [
                "___MM_MM____",
                "__MMMMMM____",
                "__MEeMeM____",
                "__MMMMMMMMMM",
                "_MMMMMMMMMM_",
                "_MMMMMMMMM__",
                "__MMMMMM____",
                "__M____M____",
                "__M____M____",
                "__M____M____"
            ]
        ],
        walk: [
            [
                "___MM_MM____",
                "__MMMMMM____",
                "__MEeMeM____",
                "__MMMMMMMMMM",
                "_MMMMMMMMMM_",
                "_MMMMMMMMM__",
                "__MMMMMM____",
                "_M______M___",
                "_M______M___",
                "_M______M___"
            ],
            [
                "___MM_MM____",
                "__MMMMMM____",
                "__MEeMeM____",
                "__MMMMMMMMMM",
                "_MMMMMMMMMM_",
                "_MMMMMMMMM__",
                "__MMMMMM____",
                "___M____M___",
                "___M____M___",
                "___M____M___"
            ]
        ]
    }
};

// =====================================================
// ELEPHANT - 14x12 pixels
// =====================================================
SPRITES.elephant = {
    size: { w: 14, h: 12 },
    frames: {
        idle: [
            [
                "____GGGG______",
                "___GGGGGG_____",
                "__GGEeGGGGGGGG",
                "__GGGGGGGGGGGG",
                "__G__GGGGGGGGG",
                "__G__GGGGGGGG_",
                "_____GGGGGGG__",
                "_____GG__GG___",
                "_____GG__GG___",
                "_____GG__GG___",
                "_____GG__GG___",
                "_____GG__GG___"
            ]
        ]
    }
};

// =====================================================
// RABBIT - 6x6 pixels
// =====================================================
SPRITES.rabbit = {
    size: { w: 6, h: 6 },
    frames: {
        idle: [
            [
                "_W__W_",
                "_WWWW_",
                "_WeWW_",
                "__WW__",
                "__WW__",
                "__WW__"
            ]
        ],
        walk: [
            [
                "_W__W_",
                "_WWWW_",
                "_WeWW_",
                "__WW__",
                "_W__W_",
                "_W__W_"
            ],
            [
                "_W__W_",
                "_WWWW_",
                "_WeWW_",
                "__WW__",
                "__WW__",
                "__WW__"
            ]
        ]
    }
};

// =====================================================
// SNAKE - 10x4 pixels
// =====================================================
SPRITES.snake = {
    size: { w: 10, h: 4 },
    frames: {
        idle: [
            [
                "NN________",
                "NeNNNNNNNN",
                "__________",
                "__________"
            ]
        ],
        walk: [
            [
                "NN________",
                "NeNNNN____",
                "_____NNNN_",
                "_________N"
            ],
            [
                "NN________",
                "NeNNNNNNNN",
                "__________",
                "__________"
            ]
        ]
    }
};

// =====================================================
// DEER - 12x10 pixels
// =====================================================
SPRITES.deer = {
    size: { w: 12, h: 10 },
    frames: {
        idle: [
            [
                "_M_____M____",
                "_MM___MM____",
                "__MMMMMM____",
                "__MEeMeMMMM_",
                "___MMMMMMMMM",
                "____MMMMMM__",
                "____MM__MM__",
                "____M____M__",
                "____M____M__",
                "____M____M__"
            ]
        ],
        walk: [
            [
                "_M_____M____",
                "_MM___MM____",
                "__MMMMMM____",
                "__MEeMeMMMM_",
                "___MMMMMMMMM",
                "____MMMMMM__",
                "___M____M___",
                "___M____M___",
                "___M____M___",
                "___M____M___"
            ],
            [
                "_M_____M____",
                "_MM___MM____",
                "__MMMMMM____",
                "__MEeMeMMMM_",
                "___MMMMMMMMM",
                "____MMMMMM__",
                "_____M____M_",
                "_____M____M_",
                "_____M____M_",
                "_____M____M_"
            ]
        ]
    }
};

// =====================================================
// TEMPLE - 16x14 pixels
// =====================================================
SPRITES.temple = {
    size: { w: 16, h: 14 },
    frames: {
        idle: [
            [
                "______YY______",
                "_____YYYY_____",
                "____XXXXXX____",
                "___XXXXXXXX___",
                "__XXXXXXXXXX__",
                "_XXXXXXXXXXXX_",
                "___XX____XX___",
                "___XX____XX___",
                "___XX____XX___",
                "___XX_KK_XX___",
                "___XX_KK_XX___",
                "___XXXXXXXX___",
                "__XXXXXXXXXX__",
                "XXXXXXXXXXXXXX"
            ]
        ]
    }
};

// =====================================================
// MARKET - 14x10 pixels
// =====================================================
SPRITES.market = {
    size: { w: 14, h: 10 },
    frames: {
        idle: [
            [
                "__RRRRRRRRRR__",
                "_RRRRRRRRRRRR_",
                "RRRRRRRRRRRRRR",
                "__KKKKKKKKKK__",
                "__K__KKKK__K__",
                "__K__KKKK__K__",
                "__NNNNNNNNNN__",
                "__N__NNNN__N__",
                "__N__NNNN__N__",
                "__NNNNNNNNNN__"
            ]
        ]
    }
};

// =====================================================
// MINE - 12x10 pixels
// =====================================================
SPRITES.mine = {
    size: { w: 12, h: 10 },
    frames: {
        idle: [
            [
                "____XXXX____",
                "___XXXXXX___",
                "__XX_XX_XX__",
                "_XXXXXXXXXX_",
                "_XXXXXXXXXX_",
                "_XX_KKKK_XX_",
                "_XX_KKKK_XX_",
                "_XXXXXXXXXX_",
                "XXXXXXXXXXXX",
                "XXXXXXXXXXXX"
            ]
        ]
    }
};

// =====================================================
// WINDMILL - 10x14 pixels
// =====================================================
SPRITES.windmill = {
    size: { w: 10, h: 14 },
    frames: {
        idle: [
            [
                "____KK____",
                "___K__K___",
                "__K____K__",
                "KKKK__KKKK",
                "KKKK__KKKK",
                "__K____K__",
                "___KKKK___",
                "___XXXX___",
                "___XXXX___",
                "___XXXX___",
                "___XXXX___",
                "___XXXX___",
                "__XXXXXX__",
                "_XXXXXXXX_"
            ]
        ]
    }
};

// =====================================================
// CASTLE - 18x16 pixels
// =====================================================
SPRITES.castle = {
    size: { w: 18, h: 16 },
    frames: {
        idle: [
            [
                "_X_X________X_X___",
                "_XXX________XXX___",
                "_XXX________XXX___",
                "_XXX__X__X__XXX___",
                "XXXXXXXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXXXXXXX",
                "XX__XXXX__XXXX__XX",
                "XX__XXXX__XXXX__XX",
                "XX__XXXX__XXXX__XX",
                "XX__XXXX__XXXX__XX",
                "XX__XXXXXXXXXX__XX",
                "XX__XX_KKKK_XX__XX",
                "XX__XX_KKKK_XX__XX",
                "XX__XXXXXXXXXX__XX",
                "XXXXXXXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXXXXXXX"
            ]
        ]
    }
};

// =====================================================
// VOLCANO - 14x12 pixels
// =====================================================
SPRITES.volcano = {
    size: { w: 14, h: 12 },
    frames: {
        idle: [
            [
                "______fF______",
                "_____fYYf_____",
                "____fYFFYf____",
                "_____XXXX_____",
                "____XXXXXX____",
                "___XXXXXXXX___",
                "__XXXXXXXXXX__",
                "_XXXXXXXXXXXX_",
                "XXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXX"
            ]
        ],
        erupting: [
            [
                "___fYf__fYf___",
                "____Yf__fY____",
                "_____fFFf_____",
                "____FFFFFF____",
                "_____XXXX_____",
                "____XXXXXX____",
                "___XXXXXXXX___",
                "__XXXXXXXXXX__",
                "_XXXXXXXXXXXX_",
                "XXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXX"
            ],
            [
                "____fYfYf_____",
                "_____YfY______",
                "____fFYFf_____",
                "_____FFFF_____",
                "_____XXXX_____",
                "____XXXXXX____",
                "___XXXXXXXX___",
                "__XXXXXXXXXX__",
                "_XXXXXXXXXXXX_",
                "XXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXX",
                "XXXXXXXXXXXXXX"
            ]
        ]
    }
};

// =====================================================
// TORNADO - 8x12 pixels
// =====================================================
SPRITES.tornado = {
    size: { w: 8, h: 12 },
    frames: {
        idle: [
            [
                "_GGGGGG_",
                "__GGGG__",
                "___GG___",
                "__GGGG__",
                "___GG___",
                "__GGGG__",
                "___GG___",
                "__GGGG__",
                "___GG___",
                "___GG___",
                "___GG___",
                "___GG___"
            ],
            [
                "GGGGGG__",
                "_GGGG___",
                "__GG____",
                "_GGGG___",
                "__GG____",
                "_GGGG___",
                "__GG____",
                "_GGGG___",
                "__GG____",
                "__GG____",
                "__GG____",
                "__GG____"
            ]
        ]
    }
};

// =====================================================
// LIGHTNING - 6x12 pixels
// =====================================================
SPRITES.lightning = {
    size: { w: 6, h: 12 },
    frames: {
        idle: [
            [
                "_YYYY_",
                "_YYY__",
                "__YY__",
                "__YYY_",
                "___YY_",
                "__YYYY",
                "___YY_",
                "___Y__",
                "___Y__",
                "___Y__",
                "___Y__",
                "___Y__"
            ]
        ]
    }
};

// Get sprite data
function getSprite(name) {
    return SPRITES[name.toLowerCase()] || null;
}

// Export for use
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { COLORS, SPRITES, getAvailableSprites, hasSprite, getSprite };
}
