using FriteCollection2;
using FriteCollection2.Entity;
using Microsoft.Xna.Framework.Graphics;
using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace MonogameCanvas1.FriteCollection2
{
    public class FriteHelper
    {
        public static void InitializeTheUsual(GraphicsDevice device, int screenw, int screenh)
        {
            TextureRenderer.CreateDefaultTexture(device);
            Space.parent = new Microsoft.Xna.Framework.Rectangle(0, 0, screenw, screenh);
        }
    }
}
